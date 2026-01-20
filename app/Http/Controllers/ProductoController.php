<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function index() {
        $productos = Producto::all(); // Obtener toda la tabla
        return view('productos.index', compact('productos'));
    }
}
