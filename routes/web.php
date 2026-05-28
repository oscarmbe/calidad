<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Ruta de prueba
Route::get('/test', function () {
    return 'Laravel funcionando correctamente';
});
