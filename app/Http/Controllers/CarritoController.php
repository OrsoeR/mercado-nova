<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CarritoController extends Controller
{
    public function index(): View
    {
        $carrito = session()->get('carrito', []);

        $productos = Producto::with('imagenes')
            ->whereIn('id', array_keys($carrito))
            ->get()
            ->keyBy('id');

        $total = 0;

        foreach ($carrito as $productoId => $cantidad) {
            $producto = $productos->get($productoId);

            if ($producto) {
                $total += (float) $producto->precio * (int) $cantidad;
            }
        }

        return view('carrito.index', compact('carrito', 'productos', 'total'));
    }

    public function agregar(Request $request, Producto $producto): RedirectResponse
    {
        $request->validate([
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);

        if ($producto->existencia < 1) {
            return back()->with('error', 'Este producto no tiene existencias.');
        }

        $cantidad = (int) $request->cantidad;

        if ($cantidad > $producto->existencia) {
            return back()->with('error', 'La cantidad supera las existencias disponibles.');
        }

        $carrito = session()->get('carrito', []);

        $cantidadActual = (int) ($carrito[$producto->id] ?? 0);
        $nuevaCantidad = $cantidadActual + $cantidad;

        if ($nuevaCantidad > $producto->existencia) {
            return back()->with('error', 'La cantidad total supera las existencias disponibles.');
        }

        $carrito[$producto->id] = $nuevaCantidad;

        session()->put('carrito', $carrito);

        return redirect()
            ->route('carrito.index')
            ->with('success', 'Producto agregado al carrito.');
    }

    public function actualizar(Request $request, Producto $producto): RedirectResponse
    {
        $request->validate([
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);

        $cantidad = (int) $request->cantidad;

        if ($cantidad > $producto->existencia) {
            return back()->with('error', 'No hay suficientes existencias.');
        }

        $carrito = session()->get('carrito', []);

        if (!isset($carrito[$producto->id])) {
            return back()->with('error', 'El producto no está en tu carrito.');
        }

        $carrito[$producto->id] = $cantidad;

        session()->put('carrito', $carrito);

        return back()->with('success', 'Cantidad actualizada.');
    }

    public function eliminar(Producto $producto): RedirectResponse
    {
        $carrito = session()->get('carrito', []);

        unset($carrito[$producto->id]);

        session()->put('carrito', $carrito);

        return back()->with('success', 'Producto eliminado del carrito.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $carrito = session()->get('carrito', []);

        if (empty($carrito)) {
            return redirect()
                ->route('carrito.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        $cliente = $request->user();
        $fecha = now()->toDateString();

        $ventas = DB::transaction(function () use ($carrito, $cliente, $fecha) {

            $ids = collect(array_keys($carrito))
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values();

            $productos = Producto::whereIn('id', $ids)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($carrito as $productoId => $cantidad) {
                $producto = $productos->get($productoId);

                if (!$producto || $producto->existencia < (int) $cantidad) {
                    abort(422, 'No hay existencias suficientes para completar tu compra.');
                }
            }

            $ventasCreadas = collect();

            foreach ($carrito as $productoId => $cantidad) {
                $producto = $productos->get($productoId);

                $producto->decrement('existencia', (int) $cantidad);

                for ($i = 0; $i < (int) $cantidad; $i++) {
                    $venta = Venta::create([
                        'producto_id' => $producto->id,
                        'cliente_id' => $cliente->id,
                        'vendedor_id' => $producto->usuario_id,
                        'fecha' => $fecha,
                        'total' => $producto->precio,
                        'estado' => 'pendiente',
                    ]);

                    $ventasCreadas->push($venta);
                }
            }

            return $ventasCreadas;
        });

        session()->forget('carrito');

        foreach ($ventas as $venta) {
            Log::channel('ventas')->info('Compra registrada desde carrito', [
                'venta_id' => $venta->id,
                'producto_id' => $venta->producto_id,
                'cliente_id' => $venta->cliente_id,
                'vendedor_id' => $venta->vendedor_id,
                'total' => $venta->total,
                'estado' => $venta->estado,
                'ip' => $request->ip(),
            ]);
        }

        return redirect()
            ->route('pedidos.index')
            ->with('success', '¡Tu compra se registró correctamente y está pendiente de validación!');
    }

    public function pedidos(Request $request): View
    {
        $ventas = $request->user()
            ->ventasComoCliente()
            ->with(['producto', 'vendedor'])
            ->latest()
            ->paginate(10);

        return view('pedidos.index', compact('ventas'));
    }
}
