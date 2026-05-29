import './bootstrap';

import * as pdfjsLib from 'pdfjs-dist';

pdfjsLib.GlobalWorkerOptions.workerSrc = new URL(
    'pdfjs-dist/build/pdf.worker.min.mjs',
    import.meta.url
).href;

window.pdfjsLib = pdfjsLib;

// Contenedor plano global en window (Totalmente invisible para la reactividad de Alpine)
window.myPdfApp = {
    pdfDoc: null,
    pageRendering: false,
    pageNumPending: null,

    render(num, scale, canvasElement, callbackReady) {
        if (!this.pdfDoc || !canvasElement) return;
        this.pageRendering = true;

        this.pdfDoc.getPage(num).then((pdfPage) => {
            const ctx = canvasElement.getContext('2d');
            const viewport = pdfPage.getViewport({ scale: scale });
            
            canvasElement.height = viewport.height;
            canvasElement.width = viewport.width;

            const renderContext = {
                canvasContext: ctx,
                viewport: viewport
            };
            
            // Renderizado nativo puro sin proxies intermedios
            const renderTask = pdfPage.render(renderContext);
            
            renderTask.promise.then(() => {
                this.pageRendering = false;
                if (callbackReady) callbackReady(); // Le avisa a Alpine que terminó
                
                if (this.pageNumPending !== null) {
                    this.render(this.pageNumPending, scale, canvasElement, callbackReady);
                    this.pageNumPending = null;
                }
            }).catch(err => {
                console.error("Error en renderTask:", err);
                this.pageRendering = false;
            });
        }).catch(err => {
            console.error("Error en getPage:", err);
            this.pageRendering = false;
        });
    }
};

// Componente Alpine: Solo maneja estados numéricos planos e interfaz
document.addEventListener('alpine:init', () => {
    Alpine.data('customPdfViewer', (config) => ({
        url: config.url,
        page: 1,
        pageCount: 0,
        scale: 2.0,

        init() {
            // Deshabilitar atajos de teclado confidenciales
            window.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 's' || e.key === 'P' || e.key === 'S')) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                }
            }, true);

            if (!window.pdfjsLib) return;

            // Carga nativa del documento
            window.pdfjsLib.getDocument(this.url).promise.then((pdfDoc) => {
                window.myPdfApp.pdfDoc = pdfDoc;
                this.pageCount = pdfDoc.numPages;
                
                // Forzamos a esperar que el modal de Filament se termine de abrir en el DOM
                setTimeout(() => {
                    this.triggerRender();
                }, 150);
            }).catch(err => {
                console.error("Error cargando PDF:", err);
            });
        },

        triggerRender() {
            const canvas = this.$refs.pdfCanvas;
            if (!canvas) return;

            if (window.myPdfApp.pageRendering) {
                window.myPdfApp.pageNumPending = this.page;
            } else {
                window.myPdfApp.render(this.page, this.scale, canvas, () => {
                    // Callback opcional por si necesitas reaccionar en la UI
                });
            }
        },

        prevPage() {
            if (this.page <= 1) return;
            this.page--;
            this.triggerRender();
        },

        nextPage() {
            if (this.page >= this.pageCount) return;
            this.page++;
            this.triggerRender();
        }
    }));
});