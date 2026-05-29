<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Visor Seguro de Documentos</title>
    <style>
        body, html { margin: 0; padding: 0; height: 100%; overflow: hidden; background-color: #525659; }
        /* Evita que seleccionen texto o interactúen agresivamente */
        iframe { width: 100%; height: 100%; border: none; user-select: none; }
    </style>
</head>
<oncontextmenu="return false"> <iframe src="{{ route('procedimientos.stream', $filename) }}#toolbar=0&navpanes=0&scrollbar=0"></iframe>

    <script>
        // Bloquear comandos de teclado comunes (Ctrl+P, Ctrl+S, Ctrl+U, F12)
        document.addEventListener('keydown', function(e) {
            if (
                (e.ctrlKey && e.key === 'p') || // Imprimir
                (e.ctrlKey && e.key === 's') || // Guardar
                (e.ctrlKey && e.key === 'u') || // Ver código fuente
                (e.key === 'F12')               // Herramientas de desarrollador
            ) {
                e.preventDefault();
                alert('Esta acción no está permitida por políticas de confidencialidad.');
                return false;
            }
        });
    </script>
</body>
</html>