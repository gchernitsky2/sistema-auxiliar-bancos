@extends('layouts.app-gray')

@section('title', 'Notas iCloud')

@section('content')
<div class="container-custom">
    <div class="header-section">
        <div>
            <h1 style="margin: 0; color: var(--text-primary); font-size: 1.75rem; font-weight: 700;">
                <i class="fas fa-sticky-note"></i> Notas iCloud
            </h1>
            <p style="margin: 0.5rem 0 0 0; color: var(--text-secondary);">Accede a tus notas de iCloud directamente</p>
        </div>
        <div>
            <button onclick="abrirNotasEnNuevaVentana()" class="btn-accion" style="background: #3b82f6; color: white;">
                <i class="fas fa-external-link-alt"></i> Abrir en Nueva Ventana
            </button>
        </div>
    </div>

    <!-- Nota informativa -->
    <div style="background: #eff6ff; border: 2px solid #3b82f6; border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem;">
        <p style="margin: 0; font-size: 0.875rem; color: #1e40af;">
            <i class="fas fa-info-circle"></i> <strong>Acceso a iCloud Notes:</strong> Las notas de iCloud están embebidas a continuación. Si no se muestran correctamente, haz clic en el botón "Abrir en Nueva Ventana" arriba.
        </p>
    </div>

    <!-- iframe de iCloud Notes -->
    <div class="card-modern" style="padding: 0; overflow: hidden; height: calc(100vh - 250px); min-height: 600px;">
        <iframe
            id="icloud-notes-frame"
            src="https://www.icloud.com/notes/"
            style="width: 100%; height: 100%; border: none;"
            onload="handleIframeLoad()"
            onerror="handleIframeError()">
        </iframe>
    </div>

    <!-- Mensaje de error (oculto por defecto) -->
    <div id="error-message" style="display: none; background: #fee; border: 2px solid #f87171; border-radius: 8px; padding: 2rem; margin-top: 1.5rem; text-align: center;">
        <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #ef4444; margin-bottom: 1rem;"></i>
        <h3 style="color: #991b1b; margin-bottom: 0.5rem;">No se puede cargar iCloud Notes en un iframe</h3>
        <p style="color: #7f1d1d; margin-bottom: 1.5rem;">Por razones de seguridad, iCloud no permite que sus páginas se muestren en iframes embebidos.</p>
        <button onclick="abrirNotasEnNuevaVentana()" class="btn-accion" style="background: #3b82f6; color: white; font-size: 1rem; padding: 0.75rem 1.5rem;">
            <i class="fas fa-external-link-alt"></i> Abrir iCloud Notes en Nueva Ventana
        </button>
    </div>
</div>

<style>
:root {
    --bg-primary: #ffffff;
    --bg-secondary: #f9fafb;
    --bg-tertiary: #f3f4f6;
    --text-primary: #111827;
    --text-secondary: #6b7280;
    --border-primary: #e5e7eb;
    --border-secondary: #d1d5db;
}

.container-custom {
    max-width: 1800px;
    margin: 0 auto;
    padding: 0.5rem 1rem 2rem 0.5rem;
}

.header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 3px solid var(--border-primary);
}

.card-modern {
    background: var(--bg-primary);
    border: 1px solid var(--border-primary);
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.btn-accion {
    padding: 0.65rem 1.25rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    transition: all 0.2s;
}

.btn-accion:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
}

#icloud-notes-frame {
    transition: opacity 0.3s;
}

#error-message {
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
function abrirNotasEnNuevaVentana() {
    window.open('https://www.icloud.com/notes/', '_blank', 'width=1200,height=800');
}

function handleIframeLoad() {
    console.log('iframe loaded');
    // Intentar detectar si el iframe fue bloqueado
    setTimeout(() => {
        try {
            const iframe = document.getElementById('icloud-notes-frame');
            // Si el iframe fue bloqueado, mostrará el mensaje de error
            if (!iframe.contentWindow || !iframe.contentWindow.location) {
                mostrarError();
            }
        } catch (e) {
            // Error de acceso = iframe bloqueado (esperado con iCloud)
            console.log('iCloud blocking detected (expected)');
            // No mostramos error aquí porque es normal
        }
    }, 2000);
}

function handleIframeError() {
    mostrarError();
}

function mostrarError() {
    document.getElementById('error-message').style.display = 'block';
    document.getElementById('icloud-notes-frame').style.opacity = '0.3';
}

// Verificar si hay problemas de carga después de 5 segundos
setTimeout(() => {
    const iframe = document.getElementById('icloud-notes-frame');
    try {
        // Intentar acceder al documento del iframe
        const doc = iframe.contentDocument || iframe.contentWindow.document;
        if (!doc || doc.readyState !== 'complete') {
            // Si no podemos acceder, probablemente está bloqueado
            // No mostramos error automáticamente porque puede estar cargando
        }
    } catch (e) {
        // Error de acceso = iframe bloqueado
        // No mostramos error porque es comportamiento esperado
        console.log('iCloud requires direct access');
    }
}, 5000);
</script>

@endsection
