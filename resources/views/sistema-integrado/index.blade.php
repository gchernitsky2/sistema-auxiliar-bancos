@extends('layouts.app-modern')

@section('header', '💰 Sistema Bancario y Presupuestal Integrado')

@section('content')
<style>
    .integrated-system {
        font-family: 'Calibri', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }
    
    .metric-card-int {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        text-align: center;
        transition: transform 0.2s;
    }
    
    .metric-card-int:hover {
        transform: translateY(-3px);
    }
    
    .metric-icon {
        font-size: 28px;
        margin-bottom: 8px;
    }
    
    .metric-value {
        font-size: 28px;
        font-weight: bold;
        background: linear-gradient(135deg, rgb(var(--primary)), rgb(var(--primary-dark)));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 8px 0;
    }
    
    .metric-label {
        color: #6b7280;
        font-size: 13px;
    }
    
    .metric-change {
        font-size: 12px;
        padding: 2px 8px;
        border-radius: 12px;
        display: inline-block;
        margin-top: 5px;
    }
    
    .metric-change.positive {
        background: #d1fae5;
        color: #065f46;
    }
    
    .metric-change.negative {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .unified-panel {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        margin-bottom: 25px;
    }
    
    .panel-header-int {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f3f4f6;
    }
    
    .panel-header-int h2 {
        color: #1f2937;
        font-size: 20px;
        flex: 1;
    }
    
    .transaction-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .form-group-int {
        display: flex;
        flex-direction: column;
    }
    
    .form-group-int label {
        color: #4b5563;
        font-size: 13px;
        margin-bottom: 5px;
        font-weight: 500;
    }
    
    .form-group-int input,
    .form-group-int select {
        padding: 10px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.2s;
    }
    
    .form-group-int input:focus,
    .form-group-int select:focus {
        outline: none;
        border-color: rgb(var(--primary));
    }
    
    .form-actions-int {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }
    
    .account-balance-card {
        background: linear-gradient(135deg, rgb(var(--primary)), rgb(var(--primary-dark)));
        color: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
    }
    
    .balance-title {
        font-size: 14px;
        opacity: 0.9;
        margin-bottom: 5px;
    }
    
    .balance-amount {
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 10px;
    }
    
    .balance-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-top: 15px;
    }
    
    .balance-item {
        background: rgba(255, 255, 255, 0.1);
        padding: 10px;
        border-radius: 8px;
    }
    
    .balance-item-name {
        font-size: 12px;
        opacity: 0.8;
    }
    
    .balance-item-value {
        font-size: 16px;
        font-weight: 600;
        margin-top: 2px;
    }
    
    .reconciliation-bar {
        background: #f0fdf4;
        border: 1px solid #86efac;
        padding: 12px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }
    
    .reconciliation-bar.pending {
        background: #fef3c7;
        border-color: #fde68a;
    }
    
    .tabs-int {
        display: flex;
        gap: 5px;
        margin-bottom: 20px;
        background: #f3f4f6;
        padding: 5px;
        border-radius: 10px;
    }
    
    .tab-int {
        padding: 8px 16px;
        border: none;
        background: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        color: #6b7280;
        transition: all 0.2s;
    }
    
    .tab-int:hover {
        background: white;
    }
    
    .tab-int.active {
        background: white;
        color: rgb(var(--primary));
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .transaction-list {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .transaction-item-int {
        display: flex;
        align-items: center;
        padding: 15px;
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.2s;
    }
    
    .transaction-item-int:hover {
        background: #f9fafb;
    }
    
    .transaction-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-right: 15px;
    }
    
    .transaction-icon-box.income {
        background: #d1fae5;
    }
    
    .transaction-icon-box.expense {
        background: #fee2e2;
    }
    
    .transaction-details-int {
        flex: 1;
    }
    
    .transaction-title {
        font-weight: 600;
        color: #1f2937;
        font-size: 14px;
    }
    
    .transaction-meta {
        color: #6b7280;
        font-size: 12px;
        margin-top: 2px;
    }
    
    .transaction-amount-int {
        font-weight: bold;
        font-size: 16px;
    }
    
    .transaction-amount-int.income {
        color: #10b981;
    }
    
    .transaction-amount-int.expense {
        color: #ef4444;
    }
    
    .budget-item {
        margin-bottom: 20px;
    }
    
    .budget-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    
    .budget-name {
        font-weight: 600;
        color: #1f2937;
        font-size: 14px;
    }
    
    .budget-stats {
        color: #6b7280;
        font-size: 13px;
    }
    
    .budget-bar {
        height: 8px;
        background: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
    }
    
    .budget-progress {
        height: 100%;
        background: linear-gradient(90deg, rgb(var(--primary)), rgb(var(--primary-dark)));
        border-radius: 4px;
        transition: width 0.5s ease;
    }
    
    .budget-progress.warning {
        background: linear-gradient(90deg, #f59e0b, #d97706);
    }
    
    .budget-progress.danger {
        background: linear-gradient(90deg, #ef4444, #dc2626);
    }
    
    .alerts-banner {
        background: #fef3c7;
        border-left: 4px solid #f59e0b;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
</style>

<div class="integrated-system">
    <!-- Panel de métricas principales -->
    <div class="metric-grid">
        <div class="metric-card-int">
            <div class="metric-icon">💵</div>
            <div class="metric-value">${{ number_format($balanceTotal, 0) }}</div>
            <div class="metric-label">Balance Total</div>
            <div class="metric-change positive">↑ {{ $cambioBalance }}%</div>
        </div>
        <div class="metric-card-int">
            <div class="metric-icon">💰</div>
            <div class="metric-value">${{ number_format($presupuestoAnual/1000000, 1) }}M</div>
            <div class="metric-label">Presupuesto Anual</div>
            <div class="metric-change positive">{{ round(($presupuestoEjecutado/$presupuestoAnual)*100) }}% ejecutado</div>
        </div>
        <div class="metric-card-int">
            <div class="metric-icon">🏦</div>
            <div class="metric-value">{{ $cuentasActivas }}</div>
            <div class="metric-label">Cuentas Activas</div>
            <div class="metric-change positive">✓ Conciliadas</div>
        </div>
        <div class="metric-card-int">
            <div class="metric-icon">📊</div>
            <div class="metric-value">${{ number_format($ingresosDelMes/1000, 0) }}K</div>
            <div class="metric-label">Ingresos del Mes</div>
            <div class="metric-change positive">↑ {{ $cambioIngresos }}%</div>
        </div>
        <div class="metric-card-int">
            <div class="metric-icon">💸</div>
            <div class="metric-value">${{ number_format($gastosDelMes/1000, 0) }}K</div>
            <div class="metric-label">Gastos del Mes</div>
            <div class="metric-change negative">↑ {{ $cambioGastos }}%</div>
        </div>
        <div class="metric-card-int">
            <div class="metric-icon">✅</div>
            <div class="metric-value">{{ $porcentajeConciliado }}%</div>
            <div class="metric-label">Conciliado</div>
            <div class="metric-change {{ $movimientosPendientes > 0 ? 'negative' : 'positive' }}">
                {{ $movimientosPendientes }} pendientes
            </div>
        </div>
    </div>

    <!-- Panel de entrada unificada -->
    <div class="unified-panel">
        <div class="panel-header-int">
            <span style="font-size: 24px;">⚡</span>
            <h2>Registro Rápido de Movimientos</h2>
            <span style="color: #6b7280; font-size: 13px;">Un solo registro actualiza bancos, presupuestos y reportes automáticamente</span>
        </div>

        <form id="transactionForm" class="transaction-form">
            @csrf
            <div class="form-group-int">
                <label>Tipo de Movimiento</label>
                <select id="transactionType" name="tipo" onchange="updateFormType()">
                    <option value="income">💵 Ingreso</option>
                    <option value="expense">💸 Gasto</option>
                    <option value="transfer">↔️ Transferencia</option>
                </select>
            </div>

            <div class="form-group-int">
                <label>Cuenta Bancaria</label>
                <select id="bankAccount" name="cuenta_bancaria_id">
                    @foreach($cuentas as $cuenta)
                        @php
                            $bankName = strtoupper($cuenta->banco->nombre);
                            $icon = '🏦';
                            if (str_contains($bankName, 'SANTANDER')) $icon = '🏧';
                            elseif (str_contains($bankName, 'BBVA')) $icon = '🏦';
                            elseif (str_contains($bankName, 'BANORTE')) $icon = '🏪';
                            elseif (str_contains($bankName, 'HSBC')) $icon = '🌐';
                        @endphp
                        <option value="{{ $cuenta->id }}">
                            {{ $icon }} {{ $cuenta->banco->nombre }} - ****{{ substr($cuenta->numero_cuenta, -4) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group-int" id="transferAccount" style="display: none;">
                <label>Cuenta Destino</label>
                <select name="cuenta_destino_id">
                    <option value="">Seleccione...</option>
                    @foreach($cuentas as $cuenta)
                        <option value="{{ $cuenta->id }}">
                            {{ $cuenta->banco->nombre }} - ****{{ substr($cuenta->numero_cuenta, -4) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group-int">
                <label>Categoría Presupuestal</label>
                <select name="categoria">
                    <option>Ventas y Servicios</option>
                    <option>Nómina y Personal</option>
                    <option>Marketing</option>
                    <option>Operaciones</option>
                    <option>Tecnología</option>
                    <option>Administración</option>
                </select>
            </div>

            <div class="form-group-int">
                <label>Monto</label>
                <input type="number" name="monto" step="0.01" placeholder="0.00" required>
            </div>

            <div class="form-group-int">
                <label>Descripción</label>
                <input type="text" name="descripcion" placeholder="Descripción del movimiento" required>
            </div>

            <div class="form-group-int">
                <label>Fecha</label>
                <input type="date" name="fecha" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="form-group-int">
                <label>Referencia/Factura</label>
                <input type="text" name="referencia" placeholder="Opcional">
            </div>
        </form>

        <div class="form-actions-int">
            <button class="btn btn-primary" onclick="saveTransaction()">
                <span>💾</span> Guardar y Actualizar Todo
            </button>
            <button class="btn btn-secondary" onclick="clearForm()">
                <span>🔄</span> Limpiar
            </button>
            <button class="btn btn-secondary" onclick="showTemplates()">
                <span>📋</span> Usar Plantilla
            </button>
        </div>
    </div>

    <!-- Alertas -->
    @if($movimientosPendientes > 0)
    <div class="alerts-banner">
        <span style="font-size: 20px;">⚠️</span>
        <div style="flex: 1;">
            <div style="font-weight: 600; color: #92400e; margin-bottom: 2px;">Acciones Pendientes</div>
            <div style="color: #92400e; font-size: 13px;">
                {{ $movimientosPendientes }} transacciones por conciliar • 
                Marketing al 85% del presupuesto • 
                3 solicitudes pendientes de aprobación
            </div>
        </div>
    </div>
    @endif

    <!-- Layout principal -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Panel izquierdo: Movimientos y Cuentas -->
        <div class="unified-panel">
            <div class="panel-header-int">
                <span style="font-size: 20px;">🏦</span>
                <h2>Movimientos Bancarios</h2>
            </div>

            <!-- Balance de cuentas -->
            <div class="account-balance-card">
                <div class="balance-title">Balance Total de Cuentas</div>
                <div class="balance-amount">${{ number_format($balanceTotal, 2) }}</div>
                <div class="balance-grid">
                    @foreach($cuentas->take(4) as $cuenta)
                    <div class="balance-item">
                        <div class="balance-item-name">{{ $cuenta->banco->nombre }}</div>
                        <div class="balance-item-value">${{ number_format($cuenta->saldo_actual, 0) }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Estado de conciliación -->
            <div class="reconciliation-bar {{ $movimientosPendientes > 0 ? 'pending' : '' }}">
                <span style="font-size: 20px;">✅</span>
                <div style="flex: 1; font-size: 14px; color: #1f2937;">
                    <strong>Conciliación:</strong> {{ $porcentajeConciliado }}% completado • 
                    {{ $movimientosPendientes }} movimientos pendientes
                </div>
                <button class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;">
                    Conciliar
                </button>
            </div>

            <!-- Tabs -->
            <div class="tabs-int">
                <button class="tab-int active" onclick="switchTab(this, 'recent')">Recientes</button>
                <button class="tab-int" onclick="switchTab(this, 'pending')">Pendientes</button>
                <button class="tab-int" onclick="switchTab(this, 'scheduled')">Programados</button>
            </div>

            <!-- Lista de transacciones -->
            <div class="transaction-list">
                @foreach($movimientosRecientes as $movimiento)
                <div class="transaction-item-int">
                    <div class="transaction-icon-box {{ $movimiento->tipo == 'abono' ? 'income' : 'expense' }}">
                        {{ $movimiento->tipo == 'abono' ? '💵' : '💸' }}
                    </div>
                    <div class="transaction-details-int">
                        <div class="transaction-title">{{ $movimiento->concepto }}</div>
                        <div class="transaction-meta">
                            {{ $movimiento->cuentaBancaria->banco->nombre }} • 
                            {{ $movimiento->fecha_movimiento->format('d/m/Y') }}
                        </div>
                    </div>
                    <div class="transaction-amount-int {{ $movimiento->tipo == 'abono' ? 'income' : 'expense' }}">
                        {{ $movimiento->tipo == 'abono' ? '+' : '-' }}${{ number_format($movimiento->monto, 2) }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Panel derecho: Control Presupuestal -->
        <div class="unified-panel">
            <div class="panel-header-int">
                <span style="font-size: 20px;">📊</span>
                <h2>Control Presupuestal</h2>
            </div>

            <!-- Gráficos de presupuesto -->
            <div class="budget-chart">
                <div class="budget-item">
                    <div class="budget-header">
                        <span class="budget-name">💼 Nómina y Personal</span>
                        <span class="budget-stats">$680K / $800K</span>
                    </div>
                    <div class="budget-bar">
                        <div class="budget-progress danger" style="width: 85%;"></div>
                    </div>
                </div>

                <div class="budget-item">
                    <div class="budget-header">
                        <span class="budget-name">🚀 Marketing</span>
                        <span class="budget-stats">$340K / $400K</span>
                    </div>
                    <div class="budget-bar">
                        <div class="budget-progress warning" style="width: 85%;"></div>
                    </div>
                </div>

                <div class="budget-item">
                    <div class="budget-header">
                        <span class="budget-name">⚙️ Operaciones</span>
                        <span class="budget-stats">$450K / $600K</span>
                    </div>
                    <div class="budget-bar">
                        <div class="budget-progress" style="width: 75%;"></div>
                    </div>
                </div>

                <div class="budget-item">
                    <div class="budget-header">
                        <span class="budget-name">💻 Tecnología</span>
                        <span class="budget-stats">$180K / $300K</span>
                    </div>
                    <div class="budget-bar">
                        <div class="budget-progress" style="width: 60%;"></div>
                    </div>
                </div>

                <div class="budget-item">
                    <div class="budget-header">
                        <span class="budget-name">📋 Administración</span>
                        <span class="budget-stats">$120K / $200K</span>
                    </div>
                    <div class="budget-bar">
                        <div class="budget-progress" style="width: 60%;"></div>
                    </div>
                </div>

                <div class="budget-item">
                    <div class="budget-header">
                        <span class="budget-name">💰 Ventas y Servicios</span>
                        <span class="budget-stats">Ingresos: $2.1M</span>
                    </div>
                    <div class="budget-bar">
                        <div class="budget-progress" style="width: 100%; background: linear-gradient(90deg, #10b981, #059669);"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateFormType() {
    const type = document.getElementById('transactionType').value;
    const transferAccount = document.getElementById('transferAccount');
    
    if (type === 'transfer') {
        transferAccount.style.display = 'block';
    } else {
        transferAccount.style.display = 'none';
    }
}

function saveTransaction() {
    const form = document.getElementById('transactionForm');
    const formData = new FormData(form);
    
    fetch('{{ route("sistema-integrado.guardar") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ Movimiento registrado exitosamente');
            clearForm();
            location.reload();
        } else {
            alert('❌ Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ Error al guardar el movimiento');
    });
}

function clearForm() {
    document.getElementById('transactionForm').reset();
    document.getElementById('transferAccount').style.display = 'none';
}

function showTemplates() {
    alert('📋 Función de plantillas en desarrollo...');
}

function switchTab(tab, type) {
    // Remover active de todos los tabs
    document.querySelectorAll('.tab-int').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    
    // Aquí se podría filtrar la lista de transacciones según el tipo
    console.log('Mostrando:', type);
}
</script>
@endsection