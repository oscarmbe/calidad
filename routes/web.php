<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage; //Importante importar Storage aquí

Route::get('/', function () {
    return view('welcome');
});

// Ruta de prueba
Route::get('/test', function () {
    return 'Laravel funcionando correctamente';
});

// 🔒 Rutas protegidas: Solo usuarios logueados pueden acceder
Route::middleware(['auth'])->group(function () {

    // 🟢 Esta es la única ruta que necesita el iframe del modal para renderizar el PDF
    Route::get('/stream-procedimiento/{filename}', function ($filename) {
        if (!Storage::disk('sacs_procedimientos')->exists($filename)) {
            abort(404);
        }
        
        return response()->file(Storage::disk('sacs_procedimientos')->path($filename), [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    })->name('procedimientos.stream');

});