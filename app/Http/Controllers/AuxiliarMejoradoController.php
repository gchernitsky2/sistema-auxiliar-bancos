<?php

namespace App\Http\Controllers;

use App\Models\MovimientoBancarioMejorado;
use App\Models\CuentaBancaria;
use App\Models\ConfiguracionLista;
use App\Models\RentaConfiguracion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuxiliarMejoradoController extends Controller
{
    /**
     * Vista principal del auxiliar mejorado
     */
    public function index(Request $request)
    {
        $query = MovimientoBancarioMejorado::with(['cuentaBancaria', 'configuracionRenta'])
            ->activos()
            ->orderBy('fecha', 'desc');

        // Aplicar filtros
        if ($request->filled('cuenta_id')) {
            $query->where('cuenta_bancaria_id', $request->cuenta_id);
        }
        if ($request->filled('clase')) {
            $query->where('clase', $request->clase);
        }
        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }
        if ($request->filled('tipo_movimiento')) {
            $query->where('tipo_movimiento', $request->tipo_movimiento);
        }
        if ($request->filled('fecha_desde')) {
            $query->where('fecha', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->where('fecha', '<=', $request->fecha_hasta);
        }

        $movimientos = $query->paginate(50);

        // Calcular totales
        $totalIngresos = (clone $query)->sum('ingreso');
        $totalEgresos = (clone $query)->sum('egreso');
        $saldo = $totalIngresos - $totalEgresos;

        // Obtener datos para filtros
        $cuentas = CuentaBancaria::activas()->with('banco')->get();
        $clases = ConfiguracionLista::tipo('clase')->activo()->ordenado()->get();
        $categorias = ConfiguracionLista::tipo('categoria')->activo()->ordenado()->get();

        return view('auxiliar-mejorado.index', compact(
            'movimientos',
            'totalIngresos',
            'totalEgresos',
            'saldo',
            'cuentas',
            'clases',
            'categorias'
        ));
    }

    /**
     * Formulario para crear nuevo movimiento
     */
    public function create()
    {
        $cuentas = CuentaBancaria::activas()->with('banco')->get();
        $clases = ConfiguracionLista::tipo('clase')->activo()->ordenado()->get();
        $categorias = ConfiguracionLista::tipo('categoria')->activo()->ordenado()->get();
        $beneficiarios = ConfiguracionLista::tipo('beneficiario')->activo()->ordenado()->get();
        $metodosPago = ConfiguracionLista::tipo('metodo_pago')->activo()->ordenado()->get();
        $rentasConfig = RentaConfiguracion::where('activo', true)->orderBy('cliente')->get();

        return view('auxiliar-mejorado.create', compact(
            'cuentas',
            'clases',
            'categorias',
            'beneficiarios',
            'metodosPago',
            'rentasConfig'
        ));
    }

    /**
     * Guardar nuevo movimiento
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'concepto' => 'required|string|max:255',
            'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
            'monto' => 'required|numeric|min:0.01',
            'clase' => 'nullable|string',
            'categoria' => 'nullable|string',
            'beneficiario' => 'nullable|string',
            'metodo_pago' => 'nullable|string',
            'cuenta_destino_id' => 'nullable|exists:cuentas_bancarias,id',
            'configuracion_renta_id' => 'nullable|exists:configuracion_rentas,id',
            'referencia' => 'nullable|string',
            'notas' => 'nullable|string',
            'mes_renta' => 'nullable|string',
            'anio_renta' => 'nullable|integer',
            'importe_neto' => 'nullable|numeric',
            'iva' => 'nullable|numeric',
            'archivo_comprobante' => 'nullable|file|mimes:pdf,jpg,jpeg,png,xlsx,xls,doc,docx|max:10240',
            'link_archivo' => 'nullable|url|max:500'
        ]);

        // Detectar si es renta (checkbox checked)
        $esRenta = $request->has('es_renta');
        $ivaDesglosado = $request->has('iva_desglosado');

        // Si se seleccionó configuración de renta, obtener datos
        $cliente = $request->cliente;
        $inmueble = $request->inmueble;
        $interior = $request->interior;
        $beneficiario = $request->beneficiario;
        $clase = $request->clase;
        $categoria = $request->categoria;
        $metodoPago = $request->metodo_pago;
        $importeNeto = $request->importe_neto ?? 0;
        $iva = $request->iva ?? 0;

        if ($request->configuracion_renta_id) {
            $rentaConfig = RentaConfiguracion::find($request->configuracion_renta_id);
            if ($rentaConfig) {
                $cliente = $rentaConfig->cliente;
                $inmueble = $rentaConfig->inmueble;
                $interior = $rentaConfig->interior;
                $ivaDesglosado = !$rentaConfig->sin_iva;

                // Calcular IVA si está desglosado
                if ($ivaDesglosado) {
                    $importeNeto = $rentaConfig->importe_neto;
                    $iva = $rentaConfig->iva;
                }
            }
        }

        // Si es renta, aplicar lógica automática
        if ($esRenta) {
            $clase = 'Administrativo';
            $categoria = 'Rentas';

            // Beneficiario y método de pago según IVA desglosado
            if ($ivaDesglosado) {
                $beneficiario = 'Bienes Raices Monica';
                $metodoPago = 'Transferencia';
            } else {
                $beneficiario = 'Efectivo';
                $metodoPago = 'Efectivo';
            }
        }

        // Manejar subida de archivo
        $archivoPath = null;
        if ($request->hasFile('archivo_comprobante')) {
            $archivoPath = $request->file('archivo_comprobante')->store('comprobantes', 'public');
        }

        $movimiento = MovimientoBancarioMejorado::create([
            'fecha' => $request->fecha,
            'concepto' => $request->concepto,
            'notas' => $request->notas,
            'cuenta_bancaria_id' => $request->cuenta_bancaria_id,
            'clase' => $clase,
            'categoria' => $categoria,
            'beneficiario' => $beneficiario,
            'metodo_pago' => $metodoPago,
            'cliente' => $cliente,
            'inmueble' => $inmueble,
            'interior' => $interior,
            'configuracion_renta_id' => $request->configuracion_renta_id,
            'monto' => $request->monto,
            'es_renta' => $esRenta,
            'mes_renta' => $request->mes_renta,
            'anio_renta' => $request->anio_renta,
            'iva_desglosado' => $ivaDesglosado,
            'importe_neto' => $importeNeto,
            'iva' => $iva,
            'cuenta_destino_id' => $request->cuenta_destino_id,
            'referencia' => $request->referencia,
            'archivo_comprobante' => $archivoPath,
            'link_archivo' => $request->link_archivo,
            'estado' => 'activo',
            'creado_por' => Auth::id()
        ]);

        return redirect()->route('auxiliar-mejorado.index')
            ->with('success', 'Movimiento registrado exitosamente.');
    }

    /**
     * Ver detalle de un movimiento
     */
    public function show($id)
    {
        $movimiento = MovimientoBancarioMejorado::with([
            'cuentaBancaria.banco',
            'cuentaDestino.banco',
            'configuracionRenta',
            'movimientoRelacionado',
            'usuario'
        ])->findOrFail($id);

        return view('auxiliar-mejorado.show', compact('movimiento'));
    }

    /**
     * Editar movimiento
     */
    public function edit($id)
    {
        $movimiento = MovimientoBancarioMejorado::findOrFail($id);
        $cuentas = CuentaBancaria::activas()->with('banco')->get();
        $clases = ConfiguracionLista::tipo('clase')->activo()->ordenado()->get();
        $categorias = ConfiguracionLista::tipo('categoria')->activo()->ordenado()->get();
        $beneficiarios = ConfiguracionLista::tipo('beneficiario')->activo()->ordenado()->get();
        $metodosPago = ConfiguracionLista::tipo('metodo_pago')->activo()->ordenado()->get();
        $rentasConfig = RentaConfiguracion::where('activo', true)->orderBy('cliente')->get();

        return view('auxiliar-mejorado.edit', compact(
            'movimiento',
            'cuentas',
            'clases',
            'categorias',
            'beneficiarios',
            'metodosPago',
            'rentasConfig'
        ));
    }

    /**
     * Actualizar movimiento
     */
    public function update(Request $request, $id)
    {
        $movimiento = MovimientoBancarioMejorado::findOrFail($id);

        $request->validate([
            'fecha' => 'required|date',
            'concepto' => 'required|string|max:255',
            'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
            'monto' => 'required|numeric|min:0.01',
            'clase' => 'nullable|string',
            'categoria' => 'nullable|string',
            'beneficiario' => 'nullable|string',
            'metodo_pago' => 'nullable|string',
            'cuenta_destino_id' => 'nullable|exists:cuentas_bancarias,id',
            'configuracion_renta_id' => 'nullable|exists:configuracion_rentas,id',
            'referencia' => 'nullable|string',
            'notas' => 'nullable|string',
            'archivo_comprobante' => 'nullable|file|mimes:pdf,jpg,jpeg,png,xlsx,xls,doc,docx|max:10240',
            'link_archivo' => 'nullable|url|max:500'
        ]);

        // Si se seleccionó configuración de renta, obtener datos
        $cliente = $request->cliente;
        $inmueble = $request->inmueble;
        $interior = $request->interior;

        if ($request->configuracion_renta_id) {
            $rentaConfig = RentaConfiguracion::find($request->configuracion_renta_id);
            if ($rentaConfig) {
                $cliente = $rentaConfig->cliente;
                $inmueble = $rentaConfig->inmueble;
                $interior = $rentaConfig->interior;
            }
        }

        // Manejar subida de archivo
        $archivoPath = $movimiento->archivo_comprobante;
        if ($request->hasFile('archivo_comprobante')) {
            // Eliminar archivo anterior si existe
            if ($archivoPath) {
                \Storage::disk('public')->delete($archivoPath);
            }
            $archivoPath = $request->file('archivo_comprobante')->store('comprobantes', 'public');
        }

        $movimiento->update([
            'fecha' => $request->fecha,
            'concepto' => $request->concepto,
            'notas' => $request->notas,
            'cuenta_bancaria_id' => $request->cuenta_bancaria_id,
            'clase' => $request->clase,
            'categoria' => $request->categoria,
            'beneficiario' => $request->beneficiario,
            'metodo_pago' => $request->metodo_pago,
            'cliente' => $cliente,
            'inmueble' => $inmueble,
            'interior' => $interior,
            'configuracion_renta_id' => $request->configuracion_renta_id,
            'monto' => $request->monto,
            'cuenta_destino_id' => $request->cuenta_destino_id,
            'referencia' => $request->referencia,
            'archivo_comprobante' => $archivoPath,
            'link_archivo' => $request->link_archivo
        ]);

        return redirect()->route('auxiliar-mejorado.index')
            ->with('success', 'Movimiento actualizado exitosamente.');
    }

    /**
     * Cancelar movimiento
     */
    public function cancelar($id)
    {
        $movimiento = MovimientoBancarioMejorado::findOrFail($id);
        $movimiento->cancelar();

        return back()->with('success', 'Movimiento cancelado exitosamente.');
    }

    /**
     * Eliminar movimiento permanentemente
     */
    public function destroy($id)
    {
        $movimiento = MovimientoBancarioMejorado::findOrFail($id);

        // Si es traspaso, también eliminar el movimiento relacionado
        if ($movimiento->es_traspaso && $movimiento->movimiento_relacionado_id) {
            $relacionado = MovimientoBancarioMejorado::find($movimiento->movimiento_relacionado_id);
            if ($relacionado) {
                $relacionado->delete();
            }
        }

        // Eliminar archivos si existen
        if ($movimiento->archivo_comprobante) {
            \Storage::disk('public')->delete($movimiento->archivo_comprobante);
        }

        $movimiento->delete();

        return back()->with('success', 'Movimiento eliminado permanentemente.');
    }

    /**
     * Copiar movimiento - Muestra el formulario de creación con datos prellenados
     */
    public function copiar($id)
    {
        $movimientoOriginal = MovimientoBancarioMejorado::findOrFail($id);

        // Obtener datos para el formulario
        $cuentas = CuentaBancaria::activas()->with('banco')->get();
        $clases = ConfiguracionLista::tipo('clase')->activo()->ordenado()->get();
        $categorias = ConfiguracionLista::tipo('categoria')->activo()->ordenado()->get();
        $beneficiarios = ConfiguracionLista::tipo('beneficiario')->activo()->ordenado()->get();
        $metodosPago = ConfiguracionLista::tipo('metodo_pago')->activo()->ordenado()->get();
        $rentasConfig = RentaConfiguracion::where('activo', true)->orderBy('cliente')->get();

        return view('auxiliar-mejorado.create', compact(
            'cuentas',
            'clases',
            'categorias',
            'beneficiarios',
            'metodosPago',
            'rentasConfig',
            'movimientoOriginal'
        ));
    }

    /**
     * API: Obtener datos de configuración de renta
     */
    public function getDatosRentaConfig($id)
    {
        $rentaConfig = RentaConfiguracion::find($id);

        if (!$rentaConfig) {
            return response()->json(['error' => 'No encontrado'], 404);
        }

        return response()->json([
            'cliente' => $rentaConfig->cliente,
            'inmueble' => $rentaConfig->inmueble,
            'interior' => $rentaConfig->interior
        ]);
    }

    /**
     * API: Obtener rentas por cliente
     */
    public function getRentasPorCliente($cliente)
    {
        $rentas = RentaConfiguracion::where('cliente', $cliente)
            ->where('activo', true)
            ->get(['id', 'cliente', 'inmueble', 'interior']);

        return response()->json($rentas);
    }

    /**
     * Exportar auxiliar
     */
    public function exportar(Request $request)
    {
        $query = MovimientoBancarioMejorado::with(['cuentaBancaria.banco'])
            ->activos()
            ->orderBy('fecha', 'desc');

        // Aplicar los mismos filtros que en index
        if ($request->filled('cuenta_id')) {
            $query->where('cuenta_bancaria_id', $request->cuenta_id);
        }
        if ($request->filled('clase')) {
            $query->where('clase', $request->clase);
        }
        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }
        if ($request->filled('tipo_movimiento')) {
            $query->where('tipo_movimiento', $request->tipo_movimiento);
        }
        if ($request->filled('fecha_desde')) {
            $query->where('fecha', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->where('fecha', '<=', $request->fecha_hasta);
        }

        $movimientos = $query->get();

        // Por ahora retornamos JSON, después se puede implementar Excel
        return response()->json($movimientos);
    }

    /**
     * API: Estadísticas del auxiliar
     */
    public function estadisticas(Request $request)
    {
        $query = MovimientoBancarioMejorado::activos();

        if ($request->filled('cuenta_id')) {
            $query->where('cuenta_bancaria_id', $request->cuenta_id);
        }

        return response()->json([
            'total_ingresos' => $query->sum('ingreso'),
            'total_egresos' => $query->sum('egreso'),
            'total_traspasos' => MovimientoBancarioMejorado::activos()->where('es_traspaso', true)->count(),
            'por_clase' => MovimientoBancarioMejorado::activos()
                ->select('clase', DB::raw('SUM(egreso) as total_egresos'), DB::raw('SUM(ingreso) as total_ingresos'))
                ->groupBy('clase')
                ->get(),
            'por_categoria' => MovimientoBancarioMejorado::activos()
                ->select('categoria', DB::raw('SUM(egreso) as total_egresos'), DB::raw('SUM(ingreso) as total_ingresos'))
                ->groupBy('categoria')
                ->get()
        ]);
    }
}
