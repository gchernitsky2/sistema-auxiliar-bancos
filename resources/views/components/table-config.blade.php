{{--
    Componente reutilizable para configuración de tablas
    Uso: @include('components.table-config', ['showMonthSelector' => true, 'showDuplicatesButton' => true])
--}}

@php
    $showColorSelector = $showColorSelector ?? true;
    $showMonthSelector = $showMonthSelector ?? false;
    $showDuplicatesButton = $showDuplicatesButton ?? false;
    $showTextControls = $showTextControls ?? true;
    $showColumnControls = $showColumnControls ?? true;
    $tableId = $tableId ?? 'main-table';
@endphp

<div class="table-config-panel" style="background: white; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);">

    {{-- Controles superiores --}}
    <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap; align-items: center;">

        {{-- Selector de Colores --}}
        @if($showColorSelector)
        <div class="color-scheme-selector">
            <label style="font-size: 0.75rem; color: #64748b; font-weight: 500; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-palette"></i> Colores de Filas
            </label>
            <select class="color-scheme-select" style="padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px; font-size: 0.875rem; cursor: pointer;">
                <option value="blue">Azul</option>
                <option value="green">Verde</option>
                <option value="purple">Púrpura</option>
                <option value="orange">Naranja</option>
                <option value="red">Rojo</option>
                <option value="gray">Gris</option>
            </select>
        </div>
        @endif

        {{-- Selector de Meses --}}
        @if($showMonthSelector)
        <div style="min-width: 200px;">
            <label style="display: block; margin-bottom: 0.5rem; font-size: 0.75rem; color: #64748b; font-weight: 500;">
                <i class="fas fa-calendar-alt"></i> Filtrar por Mes
            </label>
            <div id="month-selector-container"></div>
        </div>
        @endif

        {{-- Botón Borrar Duplicados --}}
        @if($showDuplicatesButton)
        <div style="margin-left: auto;">
            <button onclick="buscarYEliminarDuplicados()" class="btn-delete-duplicates">
                <i class="fas fa-clone"></i> Borrar Duplicados
            </button>
        </div>
        @endif

    </div>

    {{-- Controles de ajuste de texto --}}
    @if($showTextControls)
    <div style="margin-bottom: 1.5rem;">
        <h3 style="margin: 0 0 0.75rem 0; font-weight: 600; font-size: 0.875rem; color: #1e293b;">
            <i class="fas fa-text-width"></i> Ajuste de Texto
        </h3>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <button class="control-btn active" id="btnTextNormal" onclick="cambiarModoTexto('normal', '{{ $tableId }}')">
                <i class="fas fa-font"></i> Normal
            </button>
            <button class="control-btn" id="btnTextWrap" onclick="cambiarModoTexto('wrap', '{{ $tableId }}')">
                <i class="fas fa-align-left"></i> Múltiples Líneas
            </button>
            <button class="control-btn" id="btnTextShrink" onclick="cambiarModoTexto('shrink', '{{ $tableId }}')">
                <i class="fas fa-compress"></i> Encoger Texto
            </button>
        </div>
    </div>
    @endif

    {{-- Controles de ancho de columnas --}}
    @if($showColumnControls)
    <div>
        <h3 style="margin: 0 0 0.75rem 0; font-weight: 600; font-size: 0.875rem; color: #1e293b;">
            <i class="fas fa-arrows-alt-h"></i> Ajuste de Ancho de Columnas
        </h3>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
            <button class="control-btn" onclick="ajustarColumnasAutomaticamente('{{ $tableId }}')" title="Ajustar automáticamente al contenido">
                <i class="fas fa-compress-alt"></i> Ajuste Automático
            </button>
            <button class="control-btn" onclick="resetearAnchoColumnas('{{ $tableId }}')" title="Restaurar anchos predeterminados">
                <i class="fas fa-undo"></i> Restaurar Anchos
            </button>
            <span style="font-size: 0.75rem; color: #64748b; display: flex; align-items: center;">
                <i class="fas fa-info-circle" style="margin-right: 0.375rem;"></i>
                Arrastra el borde derecho de las columnas para ajustar manualmente
            </span>
        </div>
    </div>
    @endif

</div>

{{-- Scripts para funcionalidad del componente --}}
<script>
// Función para cambiar modo de texto
function cambiarModoTexto(modo, tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const cells = table.querySelectorAll('td');

    // Remover clases anteriores
    cells.forEach(cell => {
        cell.classList.remove('text-wrap', 'text-shrink', 'text-normal');
    });

    // Aplicar nueva clase
    if (modo !== 'normal') {
        cells.forEach(cell => cell.classList.add(`text-${modo}`));
    }

    // Actualizar botones activos
    document.querySelectorAll('.control-btn').forEach(btn => {
        if (btn.id && btn.id.startsWith('btnText')) {
            btn.classList.remove('active');
        }
    });

    const activeBtn = document.getElementById(`btnText${modo.charAt(0).toUpperCase() + modo.slice(1)}`);
    if (activeBtn) {
        activeBtn.classList.add('active');
    }
}

// Función para ajustar columnas automáticamente
function ajustarColumnasAutomaticamente(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const ths = table.querySelectorAll('th');
    const tds = table.querySelectorAll('td');

    [...ths, ...tds].forEach(cell => {
        cell.style.width = 'auto';
        cell.style.minWidth = 'auto';
    });

    ths.forEach((th, index) => {
        let maxWidth = 0;

        const headerWidth = th.scrollWidth;
        maxWidth = Math.max(maxWidth, headerWidth);

        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const cell = row.cells[index];
            if (cell) {
                const cellWidth = cell.scrollWidth;
                maxWidth = Math.max(maxWidth, cellWidth);
            }
        });

        const finalWidth = Math.min(maxWidth + 20, 400);
        th.style.width = finalWidth + 'px';
        th.style.minWidth = finalWidth + 'px';
    });
}

// Función para resetear ancho de columnas
function resetearAnchoColumnas(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const ths = table.querySelectorAll('th');
    const tds = table.querySelectorAll('td');

    [...ths, ...tds].forEach(cell => {
        cell.style.width = '';
        cell.style.minWidth = '';
    });
}

// Inicializar selector de meses si está presente
@if($showMonthSelector)
document.addEventListener('DOMContentLoaded', function() {
    const monthSelector = new MonthSelector('month-selector-container');

    // Escuchar cambios en la selección de meses
    document.getElementById('month-selector-container').addEventListener('monthsChanged', function(e) {
        console.log('Meses seleccionados:', e.detail.selectedMonths);

        // Disparar función de filtrado si existe
        if (typeof aplicarFiltros === 'function') {
            aplicarFiltros();
        }
    });
});
@endif
</script>
