@php
    $archivoFinal = $pdf_path ?? $pdfUrl ?? null;
@endphp

<style>
    /* Contenedor relativo rígido con dimensiones del modal */
    .secure-pdf-container {
        position: relative;
        width: 100% !important;
        height: 76vh !important;
        overflow: hidden !important;
        background-color: #1f2937;
    }

    /* El objeto PDF se estira por completo en el fondo */
    .secure-pdf-container object {
        width: 100% !important;
        height: 100% !important;
        border: none !important;
        display: block !important;
    }

    /* 🟢 EL ESCUDO TOTAL: Absorbe clics pero su propiedad pointer-events selectiva es la clave */
    .pdf-absolute-shield {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 50;
        background: rgba(0, 0, 0, 0); /* Totalmente transparente */
    }
</style>

<div class="w-full secure-pdf-container rounded-lg" 
     id="pdf-secure-root"
     x-data="pdfSecurizer()">

    @if($archivoFinal)
        <div class="pdf-absolute-shield" 
             @contextmenu.prevent.stop=""
             @selectstart.prevent=""
             @mousedown="handleShieldClick($event)"></div>

        <object 
            data="{{ route('procedimientos.stream', ['filename' => $archivoFinal]) }}#toolbar=0&navpanes=0&view=FitH" 
            type="application/pdf"
            id="pdf-object-target">
            <div class="p-4 text-center text-white">
                Tu navegador no soporta la visualización directa de PDFs.
            </div>
        </object>
    @else
        <div class="text-center p-6 bg-gray-800 rounded-lg border border-red-500 m-4 shadow-lg z-50 relative">
            <h3 class="text-lg font-bold text-white mb-1">Error de Datos</h3>
            <p class="text-sm text-gray-400">No se pudo recuperar el nombre del archivo PDF.</p>
        </div>
    @endif
</div>

<script>
    function pdfSecurizer() {
        return {
            init() {
                // Bloqueo estricto del teclado (Ctrl+P, Ctrl+S, F12)
                window.addEventListener('keydown', this.blockKeys, true);
            },
            blockKeys(e) {
                if (
                    (e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 'P' || e.key === 's' || e.key === 'S' || e.key === 'u' || e.key === 'U') || 
                    (e.key === 'F12')
                ) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    return false;
                }
            },
            handleShieldClick(e) {
                // Bloqueo inmediato si es clic derecho (2) o clic de la rueda central (1)
                if (e.button === 1 || e.button === 2) {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }
            }
        }
    }

    // Doble verificación de seguridad nativa para romper el menú contextual
    document.getElementById('pdf-secure-root').addEventListener('contextmenu', function(e) {
        e.preventDefault();
        e.stopPropagation();
    }, true);
</script>