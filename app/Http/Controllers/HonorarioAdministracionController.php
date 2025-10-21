<?php

namespace App\Http\Controllers;

use App\Models\HonorarioAdministracion;
use App\Models\HonorarioPago;
use App\Models\HonorarioPagoDetalle;
use App\Models\Movimiento;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\View;

class HonorarioAdministracionController extends Controller
{
    /**
     * Obtener todos los honorarios de administración (rentas cobradas)
     */
    public function obtener(Request $request)
    {
        try {
            // Consultar movimientos que son rentas cobradas
            $query = Movimiento::where('es_renta', true)
                ->whereNotNull('cliente');

            // Filtros opcionales
            if ($request->has('cliente') && $request->cliente != '') {
                $query->where('cliente', 'like', '%' . $request->cliente . '%');
            }

            if ($request->has('mes') && $request->mes != '') {
                $query->where('mes_renta', $request->mes);
            }

            if ($request->has('anio') && $request->anio != '') {
                $query->where('ano_renta', $request->anio);
            }

            $rentasCobradas = $query->orderBy('ano_renta', 'desc')
                ->orderBy('mes_renta', 'desc')
                ->orderBy('fecha_movimiento', 'desc')
                ->get();

            // Formatear datos para el reporte
            $honorarios = $rentasCobradas->map(function($movimiento) {
                // Si tiene IVA desglosado, usar monto_neto y monto_iva
                // Si no, NETO = TOTAL y IVA = 0
                $tieneIva = $movimiento->tiene_iva ?? false;

                if ($tieneIva) {
                    $rentaNeta = $movimiento->monto_neto ?? 0;
                    $iva = $movimiento->monto_iva ?? 0;
                    $total = $movimiento->monto ?? 0;
                } else {
                    $rentaNeta = $movimiento->monto ?? 0;
                    $iva = 0;
                    $total = $movimiento->monto ?? 0;
                }

                return [
                    'id' => $movimiento->id,
                    'fecha_cobro' => $movimiento->fecha_movimiento ? $movimiento->fecha_movimiento->format('Y-m-d') : null,
                    'periodo' => ($movimiento->mes_renta ?? '-') . '/' . ($movimiento->ano_renta ?? '-'),
                    'mes' => $movimiento->mes_renta,
                    'anio' => $movimiento->ano_renta,
                    'cliente' => $movimiento->cliente ?? '',
                    'inmueble' => $movimiento->inmueble ?? '',
                    'renta_neta' => floatval($rentaNeta),
                    'iva' => floatval($iva),
                    'total' => floatval($total),
                    'tiene_iva' => $tieneIva,
                    'concepto' => $movimiento->concepto ?? '',
                    'referencia' => $movimiento->referencia ?? ''
                ];
            });

            return response()->json([
                'success' => true,
                'honorarios' => $honorarios
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener honorarios: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Marcar un honorario como cobrado
     */
    public function marcarCobrado(Request $request, $id)
    {
        try {
            $honorario = HonorarioAdministracion::findOrFail($id);

            $honorario->update([
                'estado' => 'cobrado',
                'fecha_cobro' => now(),
                'notas' => $request->input('notas', $honorario->notas)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Honorario marcado como cobrado',
                'honorario' => $honorario
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al marcar como cobrado: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar un honorario
     */
    public function update(Request $request, $id)
    {
        try {
            $honorario = HonorarioAdministracion::findOrFail($id);

            $validated = $request->validate([
                'porcentaje_honorarios' => 'sometimes|numeric|min:0|max:100',
                'notas' => 'sometimes|string'
            ]);

            // Si se actualiza el porcentaje, recalcular monto
            if (isset($validated['porcentaje_honorarios'])) {
                $validated['monto_honorarios'] = round(
                    $honorario->renta_base * ($validated['porcentaje_honorarios'] / 100),
                    2
                );
            }

            $honorario->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Honorario actualizado exitosamente',
                'honorario' => $honorario
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener honorarios con tracking de pagos
     */
    public function obtenerConTracking(Request $request)
    {
        try {
            $query = HonorarioPago::with(['movimientoRenta', 'pagosDetalle']);

            // Filtros
            if ($request->has('cliente') && $request->cliente != '') {
                $query->where('cliente', 'like', '%' . $request->cliente . '%');
            }

            if ($request->has('mes') && $request->mes != '') {
                $query->where('mes', $request->mes);
            }

            if ($request->has('anio') && $request->anio != '') {
                $query->where('anio', $request->anio);
            }

            if ($request->has('estado') && $request->estado != '') {
                $query->where('estado', $request->estado);
            }

            $honorarios = $query->orderBy('anio', 'desc')
                ->orderBy('mes', 'desc')
                ->orderBy('fecha_generacion', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'honorarios' => $honorarios
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener honorarios: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Registrar un pago de honorario
     */
    public function registrarPago(Request $request, $id)
    {
        try {
            $honorario = HonorarioPago::findOrFail($id);

            $validated = $request->validate([
                'fecha_pago' => 'required|date',
                'monto' => 'required|numeric|min:0.01',
                'metodo_pago' => 'nullable|string|max:255',
                'referencia' => 'nullable|string|max:255',
                'movimiento_pago_id' => 'nullable|exists:movimientos,id',
                'notas' => 'nullable|string'
            ]);

            // Verificar que el monto no exceda el saldo pendiente
            if ($validated['monto'] > $honorario->saldo_pendiente) {
                return response()->json([
                    'success' => false,
                    'message' => 'El monto del pago excede el saldo pendiente ($' . number_format($honorario->saldo_pendiente, 2) . ')'
                ], 400);
            }

            // Crear el detalle del pago
            $pagoDetalle = HonorarioPagoDetalle::create([
                'honorario_pago_id' => $honorario->id,
                'movimiento_pago_id' => $validated['movimiento_pago_id'] ?? null,
                'fecha_pago' => $validated['fecha_pago'],
                'monto' => $validated['monto'],
                'metodo_pago' => $validated['metodo_pago'] ?? null,
                'referencia' => $validated['referencia'] ?? null,
                'notas' => $validated['notas'] ?? null
            ]);

            // El saldo se actualiza automáticamente por el boot method del modelo

            return response()->json([
                'success' => true,
                'message' => 'Pago registrado exitosamente',
                'pago' => $pagoDetalle,
                'honorario' => $honorario->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar pago: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener historial de pagos de un honorario
     */
    public function obtenerPagos($id)
    {
        try {
            $honorario = HonorarioPago::with('pagosDetalle.movimientoPago')->findOrFail($id);

            return response()->json([
                'success' => true,
                'honorario' => $honorario,
                'pagos' => $honorario->pagosDetalle
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener pagos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generar honorario automáticamente desde un movimiento de renta
     */
    public function generarDesdeMov(Request $request)
    {
        try {
            $validated = $request->validate([
                'movimiento_id' => 'required|exists:movimientos,id',
                'porcentaje_honorario' => 'nullable|numeric|min:0|max:100'
            ]);

            $movimiento = Movimiento::findOrFail($validated['movimiento_id']);

            // Verificar que sea una renta
            if (!$movimiento->es_renta) {
                return response()->json([
                    'success' => false,
                    'message' => 'El movimiento no es una renta'
                ], 400);
            }

            // Verificar si ya existe un honorario para esta renta
            $existe = HonorarioPago::where('movimiento_renta_id', $movimiento->id)->first();
            if ($existe) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un honorario registrado para esta renta'
                ], 400);
            }

            $porcentaje = $validated['porcentaje_honorario'] ?? 10.00;
            $montoBase = $movimiento->monto ?? 0;
            $montoHonorario = HonorarioPago::calcularHonorario($montoBase, $porcentaje);

            // Crear el honorario
            $honorario = HonorarioPago::create([
                'movimiento_renta_id' => $movimiento->id,
                'cliente' => $movimiento->cliente ?? '',
                'inmueble' => $movimiento->inmueble ?? '',
                'mes' => $movimiento->mes_renta ?? now()->month,
                'anio' => $movimiento->ano_renta ?? now()->year,
                'monto_renta_base' => $montoBase,
                'porcentaje_honorario' => $porcentaje,
                'monto_honorario' => $montoHonorario,
                'monto_pagado' => 0,
                'saldo_pendiente' => $montoHonorario,
                'estado' => 'pendiente',
                'fecha_generacion' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Honorario generado exitosamente',
                'honorario' => $honorario
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar honorario: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar persistencia de IVA
     */
    public function actualizarIva(Request $request, $id)
    {
        try {
            $movimiento = Movimiento::findOrFail($id);

            $validated = $request->validate([
                'tiene_iva' => 'required|boolean'
            ]);

            $tieneIva = $validated['tiene_iva'];
            $total = $movimiento->monto;

            if ($tieneIva) {
                // Calcular IVA del 16%
                $montoNeto = round($total / 1.16, 2);
                $montoIva = round($total - $montoNeto, 2);

                $movimiento->update([
                    'tiene_iva' => true,
                    'monto_neto' => $montoNeto,
                    'monto_iva' => $montoIva,
                    'porcentaje_iva' => 16.00
                ]);
            } else {
                // Sin IVA
                $movimiento->update([
                    'tiene_iva' => false,
                    'monto_neto' => $total,
                    'monto_iva' => 0,
                    'porcentaje_iva' => 0
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'IVA actualizado exitosamente',
                'movimiento' => $movimiento
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar IVA: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar reporte a PDF
     */
    public function exportarPDF(Request $request)
    {
        try {
            $query = Movimiento::where('es_renta', true)
                ->whereNotNull('cliente');

            // Aplicar filtros
            if ($request->has('cliente') && $request->cliente != '') {
                $query->where('cliente', 'like', '%' . $request->cliente . '%');
            }

            if ($request->has('mes') && $request->mes != '') {
                $query->where('mes_renta', $request->mes);
            }

            if ($request->has('anio') && $request->anio != '') {
                $query->where('ano_renta', $request->anio);
            }

            $rentasCobradas = $query->orderBy('ano_renta', 'desc')
                ->orderBy('mes_renta', 'desc')
                ->orderBy('fecha_movimiento', 'desc')
                ->get();

            // Calcular totales
            $totalNeto = $rentasCobradas->sum('monto_neto');
            $totalIva = $rentasCobradas->sum('monto_iva');
            $totalCobrado = $rentasCobradas->sum('monto');
            $porcentaje = $request->input('porcentaje', 10.00);
            $montoHonorarios = $totalCobrado * ($porcentaje / 100);

            // Obtener columnas visibles
            $columnasVisibles = [
                'fecha' => true,
                'periodo' => true,
                'cliente' => true,
                'inmueble' => true,
                'rentaNeta' => true,
                'iva' => true,
                'total' => true,
                'ivaDesglosado' => false
            ];

            if ($request->has('columnas')) {
                $columnasJSON = json_decode($request->columnas, true);
                if ($columnasJSON) {
                    $columnasVisibles = array_merge($columnasVisibles, $columnasJSON);
                }
            }

            $data = [
                'titulo' => 'Reporte de Honorarios por Administración',
                'fecha' => now()->format('d/m/Y H:i'),
                'rentasCobradas' => $rentasCobradas,
                'totalNeto' => $totalNeto,
                'totalIva' => $totalIva,
                'totalCobrado' => $totalCobrado,
                'porcentaje' => $porcentaje,
                'montoHonorarios' => $montoHonorarios,
                'saldoPorPagar' => $montoHonorarios, // Aquí se puede calcular con pagos realizados
                'filtros' => [
                    'cliente' => $request->cliente ?? 'Todos',
                    'mes' => $request->mes ? $this->getNombreMes($request->mes) : 'Todos',
                    'anio' => $request->anio ?? 'Todos'
                ],
                'columnas' => $columnasVisibles
            ];

            $pdf = Pdf::loadView('reportes.honorarios-pdf', $data);
            $pdf->setPaper('letter', 'landscape');

            return $pdf->download('honorarios-administracion-' . now()->format('Y-m-d') . '.pdf');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar reporte a Excel con formato completo
     */
    public function exportarExcel(Request $request)
    {
        try {
            $query = Movimiento::where('es_renta', true)
                ->whereNotNull('cliente');

            // Aplicar filtros
            if ($request->has('cliente') && $request->cliente != '') {
                $query->where('cliente', 'like', '%' . $request->cliente . '%');
            }

            if ($request->has('mes') && $request->mes != '') {
                $query->where('mes_renta', $request->mes);
            }

            if ($request->has('anio') && $request->anio != '') {
                $query->where('ano_renta', $request->anio);
            }

            $rentasCobradas = $query->orderBy('ano_renta', 'desc')
                ->orderBy('mes_renta', 'desc')
                ->orderBy('fecha_movimiento', 'desc')
                ->get();

            $porcentaje = $request->input('porcentaje', 10.00);

            // Crear el Excel con formato completo
            return Excel::download(new class($rentasCobradas, $porcentaje) implements
                \Maatwebsite\Excel\Concerns\FromCollection,
                \Maatwebsite\Excel\Concerns\WithHeadings,
                \Maatwebsite\Excel\Concerns\WithMapping,
                \Maatwebsite\Excel\Concerns\WithStyles,
                \Maatwebsite\Excel\Concerns\WithTitle,
                \Maatwebsite\Excel\Concerns\WithColumnWidths,
                \Maatwebsite\Excel\Concerns\WithEvents,
                \Maatwebsite\Excel\Concerns\ShouldAutoSize {

                private $rentasCobradas;
                private $porcentaje;

                public function __construct($rentasCobradas, $porcentaje)
                {
                    $this->rentasCobradas = $rentasCobradas;
                    $this->porcentaje = $porcentaje;
                }

                public function collection()
                {
                    return $this->rentasCobradas;
                }

                public function headings(): array
                {
                    return [
                        'Fecha de Cobro',
                        'Periodo',
                        'Cliente',
                        'Inmueble',
                        'Renta NETA',
                        'IVA',
                        'TOTAL',
                        'IVA Desglosado',
                        'Honorario (' . $this->porcentaje . '%)'
                    ];
                }

                public function map($renta): array
                {
                    $tieneIva = $renta->tiene_iva ?? false;
                    $montoNeto = $tieneIva ? ($renta->monto_neto ?? 0) : ($renta->monto ?? 0);
                    $montoIva = $tieneIva ? ($renta->monto_iva ?? 0) : 0;
                    $montoTotal = $renta->monto ?? 0;
                    $honorario = $montoTotal * ($this->porcentaje / 100);

                    return [
                        $renta->fecha_movimiento ? $renta->fecha_movimiento->format('d/m/Y') : '-',
                        ($renta->mes_renta ?? '-') . '/' . ($renta->ano_renta ?? '-'),
                        $renta->cliente ?? '',
                        $renta->inmueble ?? '',
                        $montoNeto,
                        $montoIva,
                        $montoTotal,
                        $tieneIva ? 'Sí' : 'No',
                        $honorario
                    ];
                }

                public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet)
                {
                    $lastRow = $sheet->getHighestRow();

                    // Encabezados con estilo
                    $sheet->getStyle('A1:I1')->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'color' => ['rgb' => 'FFFFFF'],
                            'size' => 12
                        ],
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'startColor' => ['rgb' => '3B82F6']
                        ],
                        'alignment' => [
                            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['rgb' => '000000']
                            ]
                        ]
                    ]);

                    // Formato de moneda para columnas de dinero (E, F, G, I)
                    $sheet->getStyle('E2:E' . $lastRow)->getNumberFormat()
                        ->setFormatCode('#,##0.00');
                    $sheet->getStyle('F2:F' . $lastRow)->getNumberFormat()
                        ->setFormatCode('#,##0.00');
                    $sheet->getStyle('G2:G' . $lastRow)->getNumberFormat()
                        ->setFormatCode('#,##0.00');
                    $sheet->getStyle('I2:I' . $lastRow)->getNumberFormat()
                        ->setFormatCode('#,##0.00');

                    // Bordes para todas las celdas con datos
                    $sheet->getStyle('A1:I' . $lastRow)->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                'color' => ['rgb' => 'CCCCCC']
                            ]
                        ]
                    ]);

                    // Alternar colores de filas
                    for ($row = 2; $row <= $lastRow; $row++) {
                        if ($row % 2 == 0) {
                            $sheet->getStyle('A' . $row . ':I' . $row)->applyFromArray([
                                'fill' => [
                                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                    'startColor' => ['rgb' => 'F8FAFC']
                                ]
                            ]);
                        }
                    }

                    // Agregar fila de totales
                    $totalRow = $lastRow + 1;
                    $sheet->setCellValue('A' . $totalRow, 'TOTALES');
                    $sheet->setCellValue('E' . $totalRow, '=SUM(E2:E' . $lastRow . ')');
                    $sheet->setCellValue('F' . $totalRow, '=SUM(F2:F' . $lastRow . ')');
                    $sheet->setCellValue('G' . $totalRow, '=SUM(G2:G' . $lastRow . ')');
                    $sheet->setCellValue('I' . $totalRow, '=SUM(I2:I' . $lastRow . ')');

                    // Estilo para fila de totales
                    $sheet->getStyle('A' . $totalRow . ':I' . $totalRow)->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'size' => 11
                        ],
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'DBEAFE']
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                                'color' => ['rgb' => '3B82F6']
                            ]
                        ]
                    ]);

                    // Formato de moneda para totales
                    $sheet->getStyle('E' . $totalRow . ':I' . $totalRow)->getNumberFormat()
                        ->setFormatCode('#,##0.00');

                    return [];
                }

                public function columnWidths(): array
                {
                    return [
                        'A' => 15,  // Fecha
                        'B' => 12,  // Periodo
                        'C' => 25,  // Cliente
                        'D' => 25,  // Inmueble
                        'E' => 15,  // Renta NETA
                        'F' => 15,  // IVA
                        'G' => 15,  // TOTAL
                        'H' => 15,  // IVA Desglosado
                        'I' => 15   // Honorario
                    ];
                }

                public function registerEvents(): array
                {
                    return [
                        \Maatwebsite\Excel\Events\AfterSheet::class => function(\Maatwebsite\Excel\Events\AfterSheet $event) {
                            // Agregar filtros automáticos
                            $event->sheet->setAutoFilter('A1:I1');

                            // Congelar primera fila
                            $event->sheet->freezePane('A2');
                        }
                    ];
                }

                public function title(): string
                {
                    return 'Honorarios Administración';
                }
            }, 'honorarios-administracion-' . now()->format('Y-m-d') . '.xlsx');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar Excel: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener nombre del mes
     */
    private function getNombreMes($mes)
    {
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        return $meses[$mes] ?? '';
    }
}
