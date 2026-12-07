<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(Request $request): View
    {
        // Categorías para la columna "Descubre", con cuántos productos
        // disponibles (con existencia) tiene cada una.
        $categorias = Categoria::orderBy('nombre')
            ->withCount([
                'productos' => fn ($q) => $q->where('existencia', '>', 0),
            ])
            ->get();

        // Categoría elegida (?categoria=ID). Si no hay o no existe, se muestran todos.
        $categoriaActual = $request->filled('categoria')
            ? $categorias->firstWhere('id', (int) $request->input('categoria'))
            : null;

        $productos = Producto::with(['categorias', 'imagenes', 'usuario'])
            ->where('existencia', '>', 0)
            ->when($categoriaActual, function ($query) use ($categoriaActual) {
                $query->whereHas('categorias', function ($q) use ($categoriaActual) {
                    $q->where('categorias.id', $categoriaActual->id);
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString(); // conserva ?categoria=... al cambiar de página

        $totalProductos = Producto::where('existencia', '>', 0)->count();

        return view('catalogo.index', compact(
            'productos',
            'categorias',
            'categoriaActual',
            'totalProductos'
        ));
    }
}