<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\ProductoImagen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Producto::class);

        $productos = Producto::with(['usuario', 'categorias', 'imagenes'])
            ->latest()
            ->paginate(10);

        return view('productos.index', compact('productos'));
    }

    public function create(): View
    {
        $this->authorize('create', Producto::class);

        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.create', compact('categorias'));
    }

    public function store(StoreProductoRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['usuario_id'] = $request->user()->id;

        $categorias = $data['categorias'] ?? [];
        $imagenes = $data['imagenes'] ?? [];

        unset($data['categorias'], $data['imagenes']);

        $producto = Producto::create($data);

        if (!empty($categorias)) {
            $producto->categorias()->sync($categorias);
        }

        foreach ($imagenes as $indice => $imagen) {
            $ruta = $imagen->store('productos', 'public');

            $producto->imagenes()->create([
                'ruta' => $ruta,
                'principal' => $indice === 0,
            ]);
        }

        Log::channel('productos')->info('Producto creado', [
            'producto_id' => $producto->id,
            'usuario_id' => $request->user()->id,
            'cantidad_imagenes' => count($imagenes),
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function show(Producto $producto): View
    {
        $this->authorize('view', $producto);

        $producto->load(['usuario', 'categorias', 'imagenes']);

        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto): View
    {
        $this->authorize('update', $producto);

        $categorias = Categoria::orderBy('nombre')->get();

        $producto->load(['categorias', 'imagenes']);

        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function update(
        UpdateProductoRequest $request,
        Producto $producto
    ): RedirectResponse {
        $data = $request->validated();

        $categorias = $data['categorias'] ?? null;
        $imagenes = $data['imagenes'] ?? [];

        unset($data['categorias'], $data['imagenes']);

        $producto->update($data);

        if ($categorias !== null) {
            $producto->categorias()->sync($categorias);
        }

        foreach ($imagenes as $imagen) {
            $ruta = $imagen->store('productos', 'public');

            $producto->imagenes()->create([
                'ruta' => $ruta,
                'principal' => false,
            ]);
        }

        Log::channel('productos')->info('Producto actualizado', [
            'producto_id' => $producto->id,
            'usuario_id' => $request->user()->id,
            'cantidad_imagenes_nuevas' => count($imagenes),
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function principalImagen(
        Producto $producto,
        ProductoImagen $imagen
    ): RedirectResponse {
        $this->authorize('update', $producto);

        if ($imagen->producto_id !== $producto->id) {
            abort(404);
        }

        // Desmarcar las imágenes anteriores.
        $producto->imagenes()->update([
            'principal' => false,
        ]);

        // Marcar la imagen seleccionada.
        $imagen->update([
            'principal' => true,
        ]);

        Log::channel('productos')->info('Imagen principal cambiada', [
            'producto_id' => $producto->id,
            'imagen_id' => $imagen->id,
            'usuario_id' => request()->user()->id,
            'ip' => request()->ip(),
        ]);

        return redirect()
            ->route('productos.edit', $producto)
            ->with('success', 'Imagen principal actualizada correctamente.');
    }

    public function destroyImagen(
        Producto $producto,
        ProductoImagen $imagen
    ): RedirectResponse {
        $this->authorize('update', $producto);

        if ($imagen->producto_id !== $producto->id) {
            abort(404);
        }

        $eraPrincipal = $imagen->principal;
        $ruta = $imagen->ruta;
        $imagenId = $imagen->id;

        // Eliminar el archivo físico.
        Storage::disk('public')->delete($ruta);

        // Eliminar registro de imagen.
        $imagen->delete();

        // Si se eliminó la principal, elegir otra.
        if ($eraPrincipal) {
            $siguienteImagen = $producto->imagenes()->first();

            if ($siguienteImagen) {
                $siguienteImagen->update([
                    'principal' => true,
                ]);
            }
        }

        Log::channel('productos')->info('Imagen de producto eliminada', [
            'producto_id' => $producto->id,
            'imagen_id' => $imagenId,
            'usuario_id' => request()->user()->id,
            'ip' => request()->ip(),
        ]);

        return redirect()
            ->route('productos.edit', $producto)
            ->with('success', 'Imagen eliminada correctamente.');
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        $this->authorize('delete', $producto);

        $id = $producto->id;
        $usuarioId = request()->user()->id;

        // Eliminar archivos físicos.
        foreach ($producto->imagenes as $imagen) {
            Storage::disk('public')->delete($imagen->ruta);
        }

        // Eliminar producto.
        $producto->delete();

        Log::channel('productos')->info('Producto eliminado', [
            'producto_id' => $id,
            'usuario_id' => $usuarioId,
            'ip' => request()->ip(),
        ]);

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
