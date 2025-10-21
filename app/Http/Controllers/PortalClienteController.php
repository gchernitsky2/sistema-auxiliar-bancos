<?php

namespace App\Http\Controllers;

use App\Models\UsuarioCliente;
use App\Models\TicketSoporte;
use App\Models\DocumentoCompartido;
use App\Models\Movimiento;
use App\Models\RelacionPagoRenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Carbon\Carbon;

class PortalClienteController extends Controller
{
    /**
     * Login de cliente
     */
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth('cliente')->attempt($credentials)) {
            return response()->json(['error' => 'Credenciales invalidas'], 401);
        }

        $usuario = auth('cliente')->user();
        $usuario->update(['ultima_sesion' => now()]);

        return response()->json([
            'token' => $token,
            'usuario' => $usuario,
            'expires_in' => auth('cliente')->factory()->getTTL() * 60,
        ]);
    }

    /**
     * Registro de nuevo cliente
     */
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios_clientes,email',
            'password' => 'required|min:8|confirmed',
            'telefono' => 'nullable|string|max:15',
        ]);

        $usuario = UsuarioCliente::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'password' => Hash::make($request->password),
            'token_verificacion' => \Str::random(60),
        ]);

        return response()->json([
            'message' => 'Registro exitoso. Por favor verifica tu email.',
            'usuario' => $usuario,
        ], 201);
    }

    /**
     * Dashboard del cliente
     */
    public function dashboard()
    {
        $usuario = auth('cliente')->user();

        // Obtener datos del dashboard
        $rentasPendientes = RelacionPagoRenta::where('cliente', $usuario->nombre)
            ->where('estado', '!=', 'pagado')
            ->sum('saldo_pendiente');

        $ultimosPagos = Movimiento::where('cliente', $usuario->nombre)
            ->where('es_renta', true)
            ->orderBy('fecha_movimiento', 'desc')
            ->take(5)
            ->get();

        $ticketsAbiertos = TicketSoporte::where('usuario_cliente_id', $usuario->id)
            ->whereIn('estado', ['abierto', 'en_proceso'])
            ->count();

        $documentosNuevos = DocumentoCompartido::where('usuario_cliente_id', $usuario->id)
            ->where('visto', false)
            ->count();

        return response()->json([
            'usuario' => $usuario,
            'estadisticas' => [
                'rentas_pendientes' => $rentasPendientes,
                'tickets_abiertos' => $ticketsAbiertos,
                'documentos_nuevos' => $documentosNuevos,
            ],
            'ultimos_pagos' => $ultimosPagos,
        ]);
    }

    /**
     * Estado de cuenta del cliente
     */
    public function estadoCuenta(Request $request)
    {
        $usuario = auth('cliente')->user();
        $anio = $request->input('anio', date('Y'));
        $mes = $request->input('mes');

        $query = RelacionPagoRenta::where('cliente', $usuario->nombre)
            ->where('anio', $anio);

        if ($mes) {
            $query->where('mes', $mes);
        }

        $rentasGeneradas = $query->get();

        // Obtener pagos realizados
        $pagosQuery = Movimiento::where('cliente', $usuario->nombre)
            ->where('es_renta', true)
            ->where('ano_renta', $anio);

        if ($mes) {
            $pagosQuery->where('mes_renta', $mes);
        }

        $pagos = $pagosQuery->get();

        return response()->json([
            'rentas_generadas' => $rentasGeneradas,
            'pagos' => $pagos,
            'total_generado' => $rentasGeneradas->sum('renta_total'),
            'total_pagado' => $pagos->sum('monto'),
            'saldo_pendiente' => $rentasGeneradas->sum('saldo_pendiente'),
        ]);
    }

    /**
     * Listar tickets del cliente
     */
    public function tickets()
    {
        $usuario = auth('cliente')->user();

        $tickets = TicketSoporte::where('usuario_cliente_id', $usuario->id)
            ->with('mensajes')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['tickets' => $tickets]);
    }

    /**
     * Listar documentos del cliente
     */
    public function documentos()
    {
        $usuario = auth('cliente')->user();

        $documentos = DocumentoCompartido::where('usuario_cliente_id', $usuario->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['documentos' => $documentos]);
    }

    /**
     * Pagar en linea
     */
    public function pagarEnLinea(Request $request)
    {
        $usuario = auth('cliente')->user();

        $request->validate([
            'monto' => 'required|numeric|min:1',
            'concepto' => 'required|string',
        ]);

        // Aqui se integraria con MercadoPago o pasarela de pagos
        return response()->json([
            'message' => 'Iniciando proceso de pago',
            'monto' => $request->monto,
        ]);
    }

    /**
     * Cerrar sesion
     */
    public function logout()
    {
        auth('cliente')->logout();

        return response()->json(['message' => 'Sesion cerrada exitosamente']);
    }
}
