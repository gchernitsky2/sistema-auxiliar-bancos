<?php

namespace App\Exports;

use App\Models\Movimiento;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class AuxiliarBancarioExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    protected $cuentaId;
    protected $fechaDesde;
    protected $fechaHasta;
    protected $auxiliar;
    protected $cuenta;

    public function __construct($cuentaId, $fechaDesde, $fechaHasta, $auxiliar, $cuenta)
    {
        $this->cuentaId = $cuentaId;
        $this->fechaDesde = $fechaDesde;
        $this->fechaHasta = $fechaHasta;
        $this->auxiliar = $auxiliar;
        $this->cuenta = $cuenta;
    }

    public function collection()
    {
        $query = Movimiento::where('cuenta_bancaria_id', $this->cuentaId)
            ->with(['tipoMovimiento', 'user'])
            ->orderBy('fecha_movimiento', 'asc')
            ->orderBy('created_at', 'asc');

        if ($this->fechaDesde) {
            $query->where('fecha_movimiento', '>=', $this->fechaDesde);
        }

        if ($this->fechaHasta) {
            $query->where('fecha_movimiento', '<=', $this->fechaHasta);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Fecha',
            'Tipo',
            'Concepto',
            'Beneficiario',
            'Referencia',
            'Cargo',
            'Abono',
            'Saldo',
            'Estado',
            'Usuario'
        ];
    }

    public function map($movimiento): array
    {
        static $saldoAcumulado = null;

        if ($saldoAcumulado === null) {
            $saldoAcumulado = $this->auxiliar['saldo_inicial'];
        }

        if ($movimiento->tipo == 'abono') {
            $saldoAcumulado += $movimiento->monto;
        } else {
            $saldoAcumulado -= $movimiento->monto;
        }

        return [
            $movimiento->fecha_movimiento ? $movimiento->fecha_movimiento->format('d/m/Y') : '',
            strtoupper($movimiento->tipo),
            $movimiento->concepto,
            $movimiento->beneficiario,
            $movimiento->referencia,
            $movimiento->tipo == 'cargo' ? $movimiento->monto : '',
            $movimiento->tipo == 'abono' ? $movimiento->monto : '',
            $saldoAcumulado,
            strtoupper($movimiento->estado ?? 'PENDIENTE'),
            $movimiento->user ? $movimiento->user->name : ''
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Agregar información de la cuenta en las primeras filas
        $sheet->insertNewRowBefore(1, 5);

        $sheet->setCellValue('A1', 'AUXILIAR BANCARIO');
        $sheet->setCellValue('A2', 'Banco: ' . $this->cuenta->banco->nombre);
        $sheet->setCellValue('A3', 'Cuenta: ' . $this->cuenta->numero_cuenta);
        $sheet->setCellValue('A4', 'Período: ' . ($this->fechaDesde ?? 'Inicio') . ' al ' . ($this->fechaHasta ?? 'Hoy'));

        // Estilos del encabezado del reporte
        $sheet->mergeCells('A1:J1');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1F2937']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        // Información de la cuenta
        $sheet->getStyle('A2:A4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11]
        ]);

        // Estilo de encabezados de columnas (fila 6)
        $sheet->getStyle('A6:J6')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '3B82F6']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Altura de filas
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getRowDimension(6)->setRowHeight(25);

        // Alineación de números
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('F7:H' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Formato de moneda
        $sheet->getStyle('F7:H' . $lastRow)->getNumberFormat()->setFormatCode('$#,##0.00');

        // Bordes para toda la tabla
        $sheet->getStyle('A6:J' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC']
                ]
            ]
        ]);

        // Alternar colores de filas
        for ($i = 7; $i <= $lastRow; $i++) {
            if ($i % 2 == 0) {
                $sheet->getStyle("A{$i}:J{$i}")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F3F4F6']
                    ]
                ]);
            }
        }

        // Agregar resumen al final
        $lastRow++;
        $sheet->setCellValue("A{$lastRow}", 'RESUMEN');
        $sheet->mergeCells("A{$lastRow}:E{$lastRow}");
        $sheet->getStyle("A{$lastRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 12],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E5E7EB']
            ]
        ]);

        $lastRow++;
        $sheet->setCellValue("A{$lastRow}", 'Saldo Inicial:');
        $sheet->setCellValue("B{$lastRow}", $this->auxiliar['saldo_inicial']);
        $sheet->getStyle("B{$lastRow}")->getNumberFormat()->setFormatCode('$#,##0.00');

        $lastRow++;
        $sheet->setCellValue("A{$lastRow}", 'Total Ingresos:');
        $sheet->setCellValue("B{$lastRow}", $this->auxiliar['total_ingresos']);
        $sheet->getStyle("B{$lastRow}")->getNumberFormat()->setFormatCode('$#,##0.00');
        $sheet->getStyle("A{$lastRow}:B{$lastRow}")->getFont()->getColor()->setRGB('10B981');

        $lastRow++;
        $sheet->setCellValue("A{$lastRow}", 'Total Egresos:');
        $sheet->setCellValue("B{$lastRow}", $this->auxiliar['total_egresos']);
        $sheet->getStyle("B{$lastRow}")->getNumberFormat()->setFormatCode('$#,##0.00');
        $sheet->getStyle("A{$lastRow}:B{$lastRow}")->getFont()->getColor()->setRGB('EF4444');

        $lastRow++;
        $sheet->setCellValue("A{$lastRow}", 'Saldo Final:');
        $sheet->setCellValue("B{$lastRow}", $this->auxiliar['saldo_final']);
        $sheet->getStyle("A{$lastRow}:B{$lastRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 12],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'DBEAFE']
            ]
        ]);
        $sheet->getStyle("B{$lastRow}")->getNumberFormat()->setFormatCode('$#,##0.00');

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12,  // Fecha
            'B' => 10,  // Tipo
            'C' => 40,  // Concepto
            'D' => 25,  // Beneficiario
            'E' => 20,  // Referencia
            'F' => 15,  // Cargo
            'G' => 15,  // Abono
            'H' => 15,  // Saldo
            'I' => 12,  // Estado
            'J' => 15,  // Usuario
        ];
    }

    public function title(): string
    {
        return 'Auxiliar Bancario';
    }
}
