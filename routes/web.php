<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionController;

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

