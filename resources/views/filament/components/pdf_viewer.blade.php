<div class="w-full h-[75vh] overflow-y-auto bg-gray-900 rounded-lg p-4 flex flex-col items-center" 
     x-data="pdfViewer({ url: '{{ $pdfUrl }}' })"
     x-init="initPdf()"
     oncontextmenu="return false;"> {{-- Bloquea clic derecho --}}
    
    <div class="flex items-center gap-4 mb-4 bg-gray-800 px-4 py-2 rounded-lg text-white select-none">
        <button type="button" @click="prevPage()" :disabled="page <= 1" class="px-3 py-1 bg-gray-700 hover:bg-gray-600 rounded disabled:opacity-40">
            Anterior
        </button>
        <span>Página <span x-text="page"></span> de <span x-text="pageCount"></span></span>
        <button type="button" @click="nextPage()" :disabled="page >= pageCount" class="px-3 py-1 bg-gray-700 hover:bg-gray-600 rounded disabled:opacity-40">
            Siguiente
        </button>
    </div>

    <div class="relative w-full flex justify-center border border-gray-700 rounded bg-black overflow-hidden shadow-inner">
        <canvas id="pdf-canvas" class="w-full max-w-4xl h-auto select-none" style="-webkit-user-select: none; user-select: none;"></canvas>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        // Configurar el worker de PDF.js requerido para procesar el archivo en segundo plano
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        function pdfViewer(config) {
            return {
                url: config.url,
                pdf: null,
                page: 1,
                pageCount: 0,
                pageRendering: false,
                pageNumPending: null,
                scale: 1.5, // Controla la calidad de renderizado inicial

                initPdf() {
                    // Bloqueo estricto de combinaciones de teclado de guardado/impresión
                    window.addEventListener('keydown', (e) => {
                        if ((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 's' || e.key === 'P' || e.key === 'S')) {
                            e.preventDefault();
                            e.stopImmediatePropagation();
                        }
                    }, true);

                    // Cargar el documento PDF mediante AJAX/Blob transparente
                    pdfjsLib.getDocument(this.url).promise.then((pdfDoc) => {
                        this.pdf = pdfDoc;
                        this.pageCount = pdfDoc.numPages;
                        this.renderPage(this.page);
                    }).catch(err => {
                        console.error("Error al cargar el PDF confidencial:", err);
                    });
                },

                renderPage(num) {
                    this.pageRendering = true;
                    this.pdf.getPage(num).then((page) => {
                        const canvas = document.getElementById('pdf-canvas');
                        const ctx = canvas.getContext('2d');

                        // Ajustar dinámicamente la escala al contenedor
                        const viewport = page.getViewport({ scale: this.scale });
                        canvas.height = viewport.height;
                        canvas.width = viewport.width;

                        const renderContext = {
                            canvasContext: ctx,
                            viewport: viewport
                        };
                        
                        const renderTask = page.render(renderContext);

                        renderTask.promise.then(() => {
                            this.pageRendering = false;
                            if (this.pageNumPending !== null) {
                                this.renderPage(this.pageNumPending);
                                this.pageNumPending = null;
                            }
                        });
                    });
                },

                queueRenderPage(num) {
                    if (this.pageRendering) {
                        this.pageNumPending = num;
                    } else {
                        this.renderPage(num);
                    }
                },

                prevPage() {
                    if (this.page <= 1) return;
                    this.page--;
                    this.queueRenderPage(this.page);
                },

                nextPage() {
                    if (this.page >= this.pageCount) return;
                    this.page++;
                    this.queueRenderPage(this.page);
                }
            }
        }
    </script>
</div>