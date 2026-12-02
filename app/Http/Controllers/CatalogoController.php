<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(): View
    {
        $productos = Producto::with(['categorias', 'imagenes', 'usuario'])
            ->where('existencia', '>', 0)
            ->latest()
            ->paginate(12);

        return view('catalogo.index', compact('productos'));
    }
}
