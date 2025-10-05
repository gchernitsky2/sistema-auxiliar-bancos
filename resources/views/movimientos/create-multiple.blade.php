@extends('layouts.app-modern')

@section('header', 'Registrar Movimientos Bancarios')

@section('content')
<div class="max-w-7xl mx-auto" x-data="movimientosMultiples()">
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg">
            <p class="font-bold">Por favor corrija los siguientes errores:</p>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Panel de Información de Cuenta -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-gray-900 rounded-xl p-6 mb-6 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold mb-2">
                    <i class="fas fa-credit-card mr-2"></i>
                    Seleccionar Cuenta Bancaria
                </h3>
                <select x-model="selectedAccount" @change="updateAccountInfo()" 
                    class="w-full max-w-md px-4 py-2 bg-white/20 backdrop-blur-sm border border-white/30 rounded-lg text-gray-900 placeholder-gray-700 focus:outline-none focus:ring-2 focus:ring-white/50"
                    style="font-family: 'Calibri', sans-serif;">
                    <option value="">Seleccione una cuenta...</option>
                    @foreach($cuentas as $cuenta)
                        <option value="{{ $cuenta->id }}" 
                            data-saldo="{{ $cuenta->saldo_actual }}"
                            data-nombre="{{ $cuenta->nombre_cuenta }}"
                            data-banco="{{ $cuenta->banco->nombre }}"
                            data-numero="{{ $cuenta->numero_cuenta }}">
                            @php
                                $bankName = strtoupper($cuenta->banco->nombre);
                                $icon = '🏦';
                                if (str_contains($bankName, 'BANAMEX') || str_contains($bankName, 'CITIBANAMEX')) $icon = '🏛️';
                                elseif (str_contains($bankName, 'BBVA') || str_contains($bankName, 'BANCOMER')) $icon = '🏦';
                                elseif (str_contains($bankName, 'SANTANDER')) $icon = '🏧';
                                elseif (str_contains($bankName, 'HSBC')) $icon = '🌐';
                                elseif (str_contains($bankName, 'SCOTIABANK')) $icon = '🏴󠁧󠁢󠁳󠁣󠁴󠁿';
                                elseif (str_contains($bankName, 'BANORTE')) $icon = '🏪';
                                elseif (str_contains($bankName, 'MIFEL')) $icon = '💼';
                                elseif (str_contains($bankName, 'INBURSA')) $icon = '🏬';
                                elseif (str_contains($bankName, 'AZTECA')) $icon = '⚡';
                                elseif (str_contains($bankName, 'EFECTIVO') || str_contains($bankName, 'CAJA')) $icon = '💵';
                                elseif (str_contains($bankName, 'WWW')) $icon = '🌐';
                            @endphp
                            {{ $icon }} {{ $cuenta->banco->nombre }} - {{ $cuenta->numero_cuenta }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Información de Saldo -->
            <div x-show="selectedAccount" class="text-right" x-cloak>
                <p class="text-sm opacity-90">Saldo Actual</p>
                <p class="text-3xl font-bold" x-text="'$' + formatNumber(currentBalance)"></p>
                <p class="text-sm mt-1">
                    <span class="opacity-90">Saldo después de movimientos:</span>
                    <span class="font-bold" x-text="'$' + formatNumber(projectedBalance)" 
                          :class="projectedBalance < 0 ? 'text-red-300' : 'text-green-300'"></span>
                </p>
            </div>
        </div>
    </div>

    <!-- Formulario de Movimientos Múltiples -->
    <form method="POST" action="{{ route('movimientos.store-multiple') }}" @submit.prevent="submitForm">
        @csrf
        <input type="hidden" name="cuenta_bancaria_id" x-model="selectedAccount">
        
        <div class="bg-surface card-shadow rounded-xl overflow-hidden">
            <div class="gradient-header p-6 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-list-alt mr-3"></i>
                    Movimientos Bancarios
                </h3>
                <button type="button" @click="addMovimiento()" 
                    class="px-4 py-2 bg-white/20 backdrop-blur-sm text-gray-900 rounded-lg hover:bg-white/30 transition flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Agregar Movimiento
                </button>
            </div>
            
            <div class="p-6">
                <!-- Lista de Movimientos -->
                <div class="space-y-4">
                    <template x-for="(movimiento, index) in movimientos" :key="movimiento.id">
                        <div class="bg-gray-50 rounded-lg p-5 relative border-2 transition-all"
                             :class="movimiento.tipo === 'cargo' ? 'border-red-200 hover:border-red-300' : 'border-green-200 hover:border-green-300'">
                            
                            <!-- Botón de eliminar -->
                            <button type="button" @click="removeMovimiento(index)" 
                                class="absolute top-3 right-3 text-red-500 hover:text-red-700">
                                <i class="fas fa-times-circle text-xl"></i>
                            </button>
                            
                            <!-- Número de movimiento -->
                            <div class="mb-3 flex items-center">
                                <span class="bg-blue-500 text-gray-900 px-3 py-1 rounded-full text-sm font-bold">
                                    Movimiento #<span x-text="index + 1"></span>
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                                <!-- Fecha -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                                        <i class="fas fa-calendar text-xs mr-1"></i>Fecha
                                    </label>
                                    <input type="date" 
                                           x-model="movimiento.fecha" 
                                           required
                                           @keydown.enter.prevent="focusNext($event)"
                                           :name="'movimientos[' + index + '][fecha_movimiento]'"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                </div>
                                
                                <!-- Tipo -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                                        <i class="fas fa-arrows-alt-v text-xs mr-1"></i>Tipo
                                    </label>
                                    <select x-model="movimiento.tipo" 
                                            @change="calculateProjectedBalance()"
                                            @keydown.enter.prevent="focusNext($event)"
                                            required
                                            :name="'movimientos[' + index + '][tipo]'"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        <option value="cargo">Cargo (-)</option>
                                        <option value="abono">Abono (+)</option>
                                    </select>
                                </div>
                                
                                <!-- Monto -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                                        <i class="fas fa-dollar-sign text-xs mr-1"></i>Importe
                                    </label>
                                    <input type="number" 
                                           x-model="movimiento.monto" 
                                           @input="onMontoChange(index); calculateProjectedBalance()" 
                                           @keydown.enter.prevent="focusNext($event)"
                                           required
                                           step="0.01" 
                                           min="0.01"
                                           :name="'movimientos[' + index + '][monto]'"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="0.00">
                                </div>
                                
                                <!-- Concepto -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                                        <i class="fas fa-file-alt text-xs mr-1"></i>Concepto
                                    </label>
                                    <input type="text" 
                                           x-model="movimiento.concepto" 
                                           required
                                           @keydown.enter.prevent="focusNext($event)"
                                           :name="'movimientos[' + index + '][concepto]'"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="Descripción del movimiento">
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                <!-- Referencia -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                                        <i class="fas fa-link text-xs mr-1"></i>Referencia
                                    </label>
                                    <input type="text" 
                                           x-model="movimiento.referencia"
                                           @keydown.enter.prevent="focusNext($event)"
                                           :name="'movimientos[' + index + '][referencia]'"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="Núm. de referencia">
                                </div>
                                
                                <!-- Beneficiario -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                                        <i class="fas fa-user text-xs mr-1"></i>Beneficiario
                                    </label>
                                    <input type="text" 
                                           x-model="movimiento.beneficiario"
                                           @keydown.enter.prevent="focusNext($event)"
                                           :name="'movimientos[' + index + '][beneficiario]'"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="Nombre del beneficiario">
                                </div>
                            </div>
                            
                            <!-- Checkboxes especiales -->
                            <div class="mt-4 p-3 bg-white rounded-lg border border-gray-200">
                                <div class="flex flex-wrap items-center gap-4">
                                    <!-- Checkbox WWW -->
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" 
                                               x-model="movimiento.es_www"
                                               :name="'movimientos[' + index + '][es_www]'"
                                               :value="true"
                                               class="mr-2 rounded text-blue-600 focus:ring-blue-500">
                                        <span class="text-sm font-medium text-gray-700">
                                            <i class="fas fa-globe mr-1 text-cyan-600"></i>WWW
                                        </span>
                                    </label>
                                    
                                    <!-- Checkbox Préstamo Socios -->
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" 
                                               x-model="movimiento.es_prestamo_socio"
                                               :name="'movimientos[' + index + '][es_prestamo_socio]'"
                                               :value="true"
                                               class="mr-2 rounded text-yellow-600 focus:ring-yellow-500">
                                        <span class="text-sm font-medium text-gray-700">
                                            <i class="fas fa-handshake mr-1 text-yellow-600"></i>Préstamo Socios
                                        </span>
                                    </label>
                                    
                                    <!-- Checkbox IVA Incluido -->
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" 
                                               x-model="movimiento.tiene_iva"
                                               @change="toggleIVA(index)"
                                               :name="'movimientos[' + index + '][tiene_iva]'"
                                               :value="true"
                                               class="mr-2 rounded text-purple-600 focus:ring-purple-500">
                                        <span class="text-sm font-medium text-gray-700">
                                            <i class="fas fa-percentage mr-1 text-purple-600"></i>IVA Incluido
                                        </span>
                                    </label>
                                </div>
                                
                                <!-- Campos IVA (mostrar si tiene_iva está activo) -->
                                <div x-show="movimiento.tiene_iva" x-transition class="mt-4 p-3 bg-purple-50 rounded-lg">
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                                % IVA
                                            </label>
                                            <select x-model="movimiento.porcentaje_iva" 
                                                    @change="calculateIVA(index)"
                                                    :name="'movimientos[' + index + '][porcentaje_iva]'"
                                                    class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-purple-500">
                                                <option value="16">16%</option>
                                                <option value="8">8%</option>
                                                <option value="0">0%</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                                Neto
                                            </label>
                                            <input type="number" 
                                                   x-model="movimiento.monto_neto"
                                                   @input="calculateFromNeto(index)"
                                                   step="0.01"
                                                   :name="'movimientos[' + index + '][monto_neto]'"
                                                   class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-purple-500"
                                                   placeholder="0.00">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                                IVA
                                            </label>
                                            <input type="number" 
                                                   x-model="movimiento.monto_iva"
                                                   readonly
                                                   step="0.01"
                                                   :name="'movimientos[' + index + '][monto_iva]'"
                                                   class="w-full px-2 py-1 text-sm border border-gray-300 rounded bg-gray-100"
                                                   placeholder="0.00">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                                Total
                                            </label>
                                            <input type="number" 
                                                   x-model="movimiento.monto"
                                                   @input="calculateFromTotal(index)"
                                                   step="0.01"
                                                   class="w-full px-2 py-1 text-sm border border-purple-300 rounded focus:ring-2 focus:ring-purple-500 font-bold"
                                                   placeholder="0.00">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                
                <!-- Botón para agregar más movimientos -->
                <div class="mt-6 text-center">
                    <button type="button" @click="addMovimiento()" 
                        class="px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-gray-900 rounded-lg hover:from-green-600 hover:to-green-700 transition shadow-md flex items-center mx-auto">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Agregar Otro Movimiento
                    </button>
                </div>
                
                <!-- Resumen de Movimientos -->
                <div x-show="movimientos.length > 0" class="mt-6 p-4 bg-blue-50 rounded-lg" x-cloak>
                    <h4 class="font-bold text-gray-800 mb-3">
                        <i class="fas fa-calculator mr-2"></i>Resumen de Movimientos
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div class="bg-white p-3 rounded">
                            <p class="text-gray-600">Total Cargos:</p>
                            <p class="text-xl font-bold text-red-600" x-text="'$' + formatNumber(totalCargos)"></p>
                        </div>
                        <div class="bg-white p-3 rounded">
                            <p class="text-gray-600">Total Abonos:</p>
                            <p class="text-xl font-bold text-green-600" x-text="'$' + formatNumber(totalAbonos)"></p>
                        </div>
                        <div class="bg-white p-3 rounded">
                            <p class="text-gray-600">Diferencia:</p>
                            <p class="text-xl font-bold" 
                               :class="(totalAbonos - totalCargos) >= 0 ? 'text-green-600' : 'text-red-600'"
                               x-text="'$' + formatNumber(totalAbonos - totalCargos)"></p>
                        </div>
                    </div>
                </div>
                
                <!-- Botones de acción -->
                <div class="mt-8 flex justify-end space-x-3">
                    <a href="{{ route('movimientos.index') }}" 
                       class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                        <i class="fas fa-times mr-2"></i>Cancelar
                    </a>
                    <button type="submit" 
                            :disabled="!selectedAccount || movimientos.length === 0"
                            class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-gray-900 rounded-lg hover:from-blue-600 hover:to-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-save mr-2"></i>Guardar Movimientos
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function movimientosMultiples() {
    return {
        selectedAccount: '{{ $cuentaPrincipal ? $cuentaPrincipal->id : '' }}',
        currentBalance: 0,
        projectedBalance: 0,
        movimientos: [],
        totalCargos: 0,
        totalAbonos: 0,
        movimientoIdCounter: 1,
        
        init() {
            // Si hay cuenta principal seleccionada, cargar su saldo
            if (this.selectedAccount) {
                this.updateAccountBalance();
            }
            this.addMovimiento();
        },
        
        addMovimiento() {
            const today = new Date().toISOString().split('T')[0];
            this.movimientos.push({
                id: this.movimientoIdCounter++,
                fecha: today,
                tipo: 'cargo',
                monto: '',
                concepto: '',
                referencia: '',
                beneficiario: '',
                es_www: false,
                es_prestamo_socio: false,
                tiene_iva: false,
                porcentaje_iva: 16,
                monto_neto: '',
                monto_iva: ''
            });
            
            // Focus en el primer campo del nuevo movimiento
            setTimeout(() => {
                const inputs = document.querySelectorAll('input[type="date"]');
                if (inputs.length > 0) {
                    inputs[inputs.length - 1].focus();
                }
            }, 100);
        },
        
        removeMovimiento(index) {
            this.movimientos.splice(index, 1);
            this.calculateProjectedBalance();
        },
        
        updateAccountInfo() {
            const select = document.querySelector('select[x-model="selectedAccount"]');
            const option = select.options[select.selectedIndex];
            
            if (option && option.dataset.saldo) {
                this.currentBalance = parseFloat(option.dataset.saldo);
                this.calculateProjectedBalance();
            }
        },
        
        calculateProjectedBalance() {
            this.totalCargos = 0;
            this.totalAbonos = 0;
            
            this.movimientos.forEach(mov => {
                const monto = parseFloat(mov.monto) || 0;
                if (mov.tipo === 'cargo') {
                    this.totalCargos += monto;
                } else {
                    this.totalAbonos += monto;
                }
            });
            
            this.projectedBalance = this.currentBalance + this.totalAbonos - this.totalCargos;
        },
        
        toggleIVA(index) {
            const mov = this.movimientos[index];
            if (mov.tiene_iva && mov.monto) {
                this.calculateIVA(index);
            } else {
                mov.monto_neto = '';
                mov.monto_iva = '';
            }
        },
        
        onMontoChange(index) {
            const mov = this.movimientos[index];
            if (mov.tiene_iva && mov.monto) {
                this.calculateIVA(index);
            }
        },
        
        calculateIVA(index) {
            const mov = this.movimientos[index];
            const total = parseFloat(mov.monto) || 0;
            const porcentaje = parseFloat(mov.porcentaje_iva) || 16;
            
            if (total > 0) {
                const neto = total / (1 + (porcentaje / 100));
                const iva = total - neto;
                
                mov.monto_neto = neto.toFixed(2);
                mov.monto_iva = iva.toFixed(2);
            }
        },
        
        calculateFromNeto(index) {
            const mov = this.movimientos[index];
            const neto = parseFloat(mov.monto_neto) || 0;
            const porcentaje = parseFloat(mov.porcentaje_iva) || 16;
            
            if (neto > 0) {
                const iva = neto * (porcentaje / 100);
                const total = neto + iva;
                
                mov.monto_iva = iva.toFixed(2);
                mov.monto = total.toFixed(2);
                this.calculateProjectedBalance();
            }
        },
        
        calculateFromTotal(index) {
            const mov = this.movimientos[index];
            if (mov.tiene_iva) {
                this.calculateIVA(index);
            }
            this.calculateProjectedBalance();
        },
        
        focusNext(event) {
            const form = event.target.form;
            const inputs = Array.from(form.querySelectorAll('input:not([type="hidden"]), select, textarea'));
            const index = inputs.indexOf(event.target);
            
            if (index > -1 && index < inputs.length - 1) {
                const nextInput = inputs[index + 1];
                nextInput.focus();
                if (nextInput.select) {
                    nextInput.select();
                }
            }
        },
        
        formatNumber(num) {
            return new Intl.NumberFormat('es-MX', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(num);
        },
        
        submitForm(event) {
            if (!this.selectedAccount) {
                alert('Por favor seleccione una cuenta bancaria');
                return;
            }
            
            if (this.movimientos.length === 0) {
                alert('Por favor agregue al menos un movimiento');
                return;
            }
            
            // Submit the form
            event.target.submit();
        }
    }
}
</script>
@endsection