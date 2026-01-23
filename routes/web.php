<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionController;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/inicio', function () {
    return view('inicio');
});

Route::get('/plantilla', function () {
    return view('plantilla');
});

Route::get('/suma', [OperacionController::class, 'index']);
// extraigo la operatoria y la paso al controlador
Route::post('/suma', [OperacionController::class, 'suma']);

Route::get('/productos', [ProductoController::class, 'index']);

