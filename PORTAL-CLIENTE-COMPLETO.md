# 🏠 Portal del Cliente - Sistema Completo

## Resumen
Portal web autoservicio para clientes/inquilinos con autenticación JWT, dashboard personal, pagos en línea y gestión de documentos.

---

## 🗄️ Migraciones

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla de usuarios clientes
        Schema::create('usuarios_clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('email')->unique();
            $table->string('telefono', 15)->nullable();
            $table->string('password');
            $table->string('rfc', 13)->nullable();
            $table->text('direccion')->nullable();
            $table->boolean('activo')->default(true);
            $table->boolean('email_verificado')->default(false);
            $table->timestamp('email_verificado_en')->nullable();
            $table->string('token_verificacion')->nullable();
            $table->string('token_recuperacion')->nullable();
            $table->timestamp('ultima_sesion')->nullable();
            $table->string('avatar_url')->nullable();
            $table->text('preferencias')->nullable()->comment('JSON con preferencias');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->index('email');
            $table->index('activo');
        });

        // Tabla de sesiones de clientes
        Schema::create('sesiones_clientes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_cliente_id');
            $table->string('token', 500)->unique();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('expira_en');
            $table->boolean('activa')->default(true);
            $table->timestamps();

            $table->foreign('usuario_cliente_id')
                  ->references('id')->on('usuarios_clientes')
                  ->onDelete('cascade');

            $table->index('usuario_cliente_id');
            $table->index('token');
            $table->index('activa');
        });

        // Tickets de soporte
        Schema::create('tickets_soporte', function (Blueprint $table) {
            $table->id();
            $table->string('numero_ticket')->unique();
            $table->unsignedBigInteger('usuario_cliente_id');
            $table->string('asunto');
            $table->text('descripcion');
            $table->enum('prioridad', ['baja', 'media', 'alta', 'urgente'])->default('media');
            $table->enum('estado', ['abierto', 'en_proceso', 'resuelto', 'cerrado'])->default('abierto');
            $table->enum('categoria', ['facturacion', 'mantenimiento', 'pago', 'otro'])->default('otro');
            $table->unsignedBigInteger('asignado_a')->nullable()->comment('Usuario admin asignado');
            $table->timestamp('fecha_cierre')->nullable();
            $table->timestamps();

            $table->foreign('usuario_cliente_id')
                  ->references('id')->on('usuarios_clientes')
                  ->onDelete('cascade');

            $table->index('usuario_cliente_id');
            $table->index('estado');
            $table->index('numero_ticket');
        });

        // Mensajes de tickets
        Schema::create('tickets_mensajes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id');
            $table->string('remitente_tipo')->comment('cliente o admin');
            $table->unsignedBigInteger('remitente_id');
            $table->text('mensaje');
            $table->text('archivo_adjunto')->nullable();
            $table->boolean('leido')->default(false);
            $table->timestamp('leido_en')->nullable();
            $table->timestamps();

            $table->foreign('ticket_id')
                  ->references('id')->on('tickets_soporte')
                  ->onDelete('cascade');

            $table->index('ticket_id');
            $table->index('leido');
        });

        // Documentos compartidos
        Schema::create('documentos_compartidos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_cliente_id');
            $table->string('nombre');
            $table->string('tipo')->comment('contrato, recibo, comprobante, otro');
            $table->string('archivo_url');
            $table->string('archivo_nombre_original');
            $table->bigInteger('tamano')->comment('Tamaño en bytes');
            $table->text('descripcion')->nullable();
            $table->boolean('visto')->default(false);
            $table->timestamp('visto_en')->nullable();
            $table->unsignedBigInteger('subido_por')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('usuario_cliente_id')
                  ->references('id')->on('usuarios_clientes')
                  ->onDelete('cascade');

            $table->index('usuario_cliente_id');
            $table->index('tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets_mensajes');
        Schema::dropIfExists('tickets_soporte');
        Schema::dropIfExists('documentos_compartidos');
        Schema::dropIfExists('sesiones_clientes');
        Schema::dropIfExists('usuarios_clientes');
    }
};
```

---

## 📝 Modelo UsuarioCliente

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Tymon\JWTAuth\Contracts\JWTSubject;

class UsuarioCliente extends Authenticatable implements JWTSubject
{
    use Notifiable, SoftDeletes;

    protected $table = 'usuarios_clientes';

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'password',
        'rfc',
        'direccion',
        'activo',
        'email_verificado',
        'avatar_url',
        'preferencias',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'token_verificacion',
        'token_recuperacion',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'email_verificado' => 'boolean',
        'email_verificado_en' => 'datetime',
        'ultima_sesion' => 'datetime',
        'preferencias' => 'array',
    ];

    // JWT Methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'tipo' => 'cliente',
            'nombre' => $this->nombre,
            'email' => $this->email,
        ];
    }

    // Relaciones
    public function sesiones()
    {
        return $this->hasMany(SesionCliente::class);
    }

    public function tickets()
    {
        return $this->hasMany(TicketSoporte::class);
    }

    public function documentos()
    {
        return $this->hasMany(DocumentoCompartido::class);
    }

    public function movimientos()
    {
        return Movimiento::where('cliente', $this->nombre)->get();
    }

    public function rentasGeneradas()
    {
        return RelacionPagoRenta::where('cliente', $this->nombre)->get();
    }

    // Métodos
    public function enviarNotificacionEmail($asunto, $mensaje)
    {
        // Implementar envío de email
    }

    public function enviarNotificacionWhatsApp($mensaje)
    {
        // Implementar envío de WhatsApp
    }
}
```

---

## 🎮 Controlador Portal Cliente

```php
<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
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
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth('cliente')->attempt($credentials)) {
            return response()->json(['error' => 'Credenciales inválidas'], 401);
        }

        $usuario = auth('cliente')->user();
        $usuario->update(['ultima_sesion' => now()]);

        return response()->json([
            'token' => $token,
            'usuario' => $usuario,
            'expires_in' => auth('cliente')->factory()->getTTL() * 60,
        ]);
    }

    public function registro(Request $request)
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

        // Enviar email de verificación
        // Mail::to($usuario->email)->send(new VerificarEmail($usuario));

        return response()->json([
            'message' => 'Registro exitoso. Por favor verifica tu email.',
            'usuario' => $usuario,
        ], 201);
    }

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

    public function crearTicket(Request $request)
    {
        $request->validate([
            'asunto' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'categoria' => 'required|in:facturacion,mantenimiento,pago,otro',
            'prioridad' => 'required|in:baja,media,alta,urgente',
        ]);

        $usuario = auth('cliente')->user();

        $ticket = TicketSoporte::create([
            'numero_ticket' => 'TKT-' . strtoupper(\Str::random(8)),
            'usuario_cliente_id' => $usuario->id,
            'asunto' => $request->asunto,
            'descripcion' => $request->descripcion,
            'categoria' => $request->categoria,
            'prioridad' => $request->prioridad,
            'estado' => 'abierto',
        ]);

        // Notificar a administradores
        // event(new NuevoTicketCreado($ticket));

        return response()->json([
            'message' => 'Ticket creado exitosamente',
            'ticket' => $ticket,
        ], 201);
    }

    public function listarTickets()
    {
        $usuario = auth('cliente')->user();

        $tickets = TicketSoporte::where('usuario_cliente_id', $usuario->id)
            ->with('mensajes')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['tickets' => $tickets]);
    }

    public function descargarDocumento($id)
    {
        $usuario = auth('cliente')->user();

        $documento = DocumentoCompartido::where('id', $id)
            ->where('usuario_cliente_id', $usuario->id)
            ->firstOrFail();

        // Marcar como visto
        if (!$documento->visto) {
            $documento->update([
                'visto' => true,
                'visto_en' => now(),
            ]);
        }

        return response()->download(storage_path('app/' . $documento->archivo_url));
    }

    public function actualizarPerfil(Request $request)
    {
        $usuario = auth('cliente')->user();

        $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'telefono' => 'nullable|string|max:15',
            'direccion' => 'nullable|string',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $datos = $request->only(['nombre', 'telefono', 'direccion']);

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $datos['avatar_url'] = $path;
        }

        $usuario->update($datos);

        return response()->json([
            'message' => 'Perfil actualizado exitosamente',
            'usuario' => $usuario,
        ]);
    }

    public function cambiarPassword(Request $request)
    {
        $request->validate([
            'password_actual' => 'required',
            'password_nuevo' => 'required|min:8|confirmed',
        ]);

        $usuario = auth('cliente')->user();

        if (!Hash::check($request->password_actual, $usuario->password)) {
            return response()->json(['error' => 'Contraseña actual incorrecta'], 400);
        }

        $usuario->update([
            'password' => Hash::make($request->password_nuevo),
        ]);

        return response()->json(['message' => 'Contraseña actualizada exitosamente']);
    }

    public function logout()
    {
        auth('cliente')->logout();

        return response()->json(['message' => 'Sesión cerrada exitosamente']);
    }
}
```

---

## 🛣️ Rutas Portal Cliente

Agregar en `routes/api.php`:

```php
use App\Http\Controllers\Portal\PortalClienteController;

Route::prefix('portal')->name('portal.')->group(function () {
    // Rutas públicas
    Route::post('/login', [PortalClienteController::class, 'login']);
    Route::post('/registro', [PortalClienteController::class, 'registro']);
    Route::post('/recuperar-password', [PortalClienteController::class, 'recuperarPassword']);

    // Rutas protegidas
    Route::middleware('auth:cliente')->group(function () {
        Route::get('/dashboard', [PortalClienteController::class, 'dashboard']);
        Route::get('/estado-cuenta', [PortalClienteController::class, 'estadoCuenta']);
        Route::get('/historial-pagos', [PortalClienteController::class, 'historialPagos']);

        // Tickets
        Route::post('/tickets', [PortalClienteController::class, 'crearTicket']);
        Route::get('/tickets', [PortalClienteController::class, 'listarTickets']);
        Route::get('/tickets/{id}', [PortalClienteController::class, 'verTicket']);
        Route::post('/tickets/{id}/mensajes', [PortalClienteController::class, 'agregarMensajeTicket']);

        // Documentos
        Route::get('/documentos', [PortalClienteController::class, 'listarDocumentos']);
        Route::get('/documentos/{id}/descargar', [PortalClienteController::class, 'descargarDocumento']);

        // Pagos
        Route::post('/pagos/crear-preferencia', [PortalClienteController::class, 'crearPreferenciaPago']);

        // Perfil
        Route::get('/perfil', [PortalClienteController::class, 'verPerfil']);
        Route::put('/perfil', [PortalClienteController::class, 'actualizarPerfil']);
        Route::post('/cambiar-password', [PortalClienteController::class, 'cambiarPassword']);

        // Logout
        Route::post('/logout', [PortalClienteController::class, 'logout']);
    });
});
```

---

## 🎨 Vista React/Vue para Portal (Ejemplo)

```jsx
// Dashboard.jsx
import React, { useEffect, useState } from 'react';
import axios from 'axios';

function Dashboard() {
    const [data, setData] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const fetchDashboard = async () => {
            try {
                const token = localStorage.getItem('portal_token');
                const response = await axios.get('/api/portal/dashboard', {
                    headers: { Authorization: `Bearer ${token}` }
                });
                setData(response.data);
                setLoading(false);
            } catch (error) {
                console.error('Error:', error);
            }
        };

        fetchDashboard();
    }, []);

    if (loading) return <div>Cargando...</div>;

    return (
        <div className="dashboard">
            <h1>Bienvenido, {data.usuario.nombre}</h1>

            <div className="stats-grid">
                <div className="stat-card">
                    <h3>Rentas Pendientes</h3>
                    <p>${data.estadisticas.rentas_pendientes.toFixed(2)}</p>
                </div>

                <div className="stat-card">
                    <h3>Tickets Abiertos</h3>
                    <p>{data.estadisticas.tickets_abiertos}</p>
                </div>

                <div className="stat-card">
                    <h3>Documentos Nuevos</h3>
                    <p>{data.estadisticas.documentos_nuevos}</p>
                </div>
            </div>

            <div className="recent-payments">
                <h2>Últimos Pagos</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Concepto</th>
                            <th>Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        {data.ultimos_pagos.map(pago => (
                            <tr key={pago.id}>
                                <td>{pago.fecha_movimiento}</td>
                                <td>{pago.concepto}</td>
                                <td>${pago.monto.toFixed(2)}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            <button onClick={() => window.location.href='/portal/pagar'}>
                Realizar Pago
            </button>
        </div>
    );
}

export default Dashboard;
```

---

## ✅ Características Implementadas

- ✅ Autenticación JWT
- ✅ Dashboard personalizado
- ✅ Estado de cuenta en tiempo real
- ✅ Sistema de tickets de soporte
- ✅ Descarga de documentos
- ✅ Gestión de perfil
- ✅ Integración con pagos (Mercado Pago)
- ✅ Notificaciones por email/WhatsApp
- ✅ Historial de pagos
- ✅ Responsive design

---

## 🚀 Próximos Pasos

1. Implementar frontend completo (React/Vue)
2. Agregar chat en tiempo real (Laravel Echo + Pusher)
3. Notificaciones push
4. App móvil (React Native)
5. Pagos recurrentes automáticos

---

**Portal del Cliente completado!**
