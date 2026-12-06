<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVentaRequest;
use App\Http\Requests\UpdateVentaRequest;
use App\Mail\VentaRegistradaMail;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class VentaController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Venta::class);

        $usuario = request()->user();

        $consulta = Venta::with([
            'producto',
            'cliente',
            'vendedor',
            'gerenteValidador',
        ]);

        if (! $usuario->hasRole(
            User::ROLE_GERENTE,
            User::ROLE_ADMINISTRADOR
        )) {
            $consulta->where(function ($query) use ($usuario) {
                $query->where('cliente_id', $usuario->id)
                    ->orWhere('vendedor_id', $usuario->id);
            });
        }

        $ventas = $consulta->latest()->paginate(10);

        return view('ventas.index', compact('ventas'));
    }

    public function create(): View
    {
        $this->authorize('create', Venta::class);

        $productos = Producto::where('existencia', '>', 0)
            ->orderBy('nombre')
            ->get();

        return view('ventas.create', compact('productos'));
    }

    public function store(StoreVentaRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $venta = DB::transaction(function () use ($datos, $request) {
            $producto = Producto::whereKey($datos['producto_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($producto->existencia < 1) {
                abort(422, 'El producto no tiene existencias.');
            }

            $producto->decrement('existencia', 1);

            return Venta::create([
                'producto_id' => $producto->id,
                'cliente_id' => $request->user()->id,
                'vendedor_id' => $producto->usuario_id,
                'fecha' => $datos['fecha'],
                'total' => $producto->precio,
                'estado' => 'pendiente',
            ]);
        });

        Log::channel('ventas')->info('Venta creada', [
            'venta_id' => $venta->id,
            'producto_id' => $venta->producto_id,
            'cliente_id' => $venta->cliente_id,
            'vendedor_id' => $venta->vendedor_id,
            'total' => $venta->total,
            'estado' => $venta->estado,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('ventas.show', $venta)
            ->with('success', 'Venta registrada correctamente.');
    }

    public function show(Venta $venta): View
    {
        $this->authorize('view', $venta);

        $venta->load([
            'producto',
            'cliente',
            'vendedor',
            'gerenteValidador',
        ]);

        return view('ventas.show', compact('venta'));
    }

    public function edit(Venta $venta): View
    {
        $this->authorize('update', $venta);

        $productos = Producto::orderBy('nombre')->get();

        return view('ventas.edit', compact('venta', 'productos'));
    }

    public function update(
        UpdateVentaRequest $request,
        Venta $venta
    ): RedirectResponse {
        $datos = $request->validated();

        $ventaId = $venta->id;

        DB::transaction(function () use ($datos, $ventaId) {
            $ventaActual = Venta::whereKey($ventaId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($ventaActual->estado !== 'pendiente') {
                abort(422, 'No se puede modificar una venta validada.');
            }

            $productoAnteriorId = $ventaActual->producto_id;
            $productoNuevoId = $datos['producto_id']
                ?? $productoAnteriorId;

            if ($productoNuevoId !== $productoAnteriorId) {
                $ids = collect([
                    $productoAnteriorId,
                    $productoNuevoId,
                ])->unique()->sort()->values();

                $productos = Producto::whereIn('id', $ids)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $productoAnterior = $productos->get(
                    $productoAnteriorId
                );

                $productoNuevo = $productos->get(
                    $productoNuevoId
                );

                if (! $productoAnterior || ! $productoNuevo) {
                    abort(422, 'No se encontraron los productos de la venta.');
                }

                if ($productoNuevo->existencia < 1) {
                    abort(422, 'El nuevo producto no tiene existencias.');
                }

                $productoAnterior->increment('existencia', 1);
                $productoNuevo->decrement('existencia', 1);

                $ventaActual->producto_id = $productoNuevo->id;
                $ventaActual->total = $productoNuevo->precio;
            }

            if (isset($datos['fecha'])) {
                $ventaActual->fecha = $datos['fecha'];
            }

            $ventaActual->save();
        });

        Log::channel('ventas')->info('Venta actualizada', [
            'venta_id' => $ventaId,
            'user_id' => $request->user()->id,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('ventas.index')
            ->with('success', 'Venta actualizada correctamente.');
    }

    public function validar(Venta $venta): RedirectResponse
    {
        $this->authorize('validar', $venta);

        $ventaId = $venta->id;
        $gerenteId = request()->user()->id;

        DB::transaction(function () use ($ventaId, $gerenteId) {
            $ventaActual = Venta::whereKey($ventaId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($ventaActual->estado !== 'pendiente') {
                abort(422, 'Esta venta ya fue validada.');
            }

            $ventaActual->update([
                'estado' => 'validada',
                'validada_at' => now(),
                'validada_por' => $gerenteId,
            ]);
        });

        Log::channel('ventas')->info('Venta validada', [
            'venta_id' => $ventaId,
            'gerente_id' => $gerenteId,
            'ip' => request()->ip(),
        ]);

        // Recuperar la venta con sus relaciones.
        $ventaValidada = Venta::with([
            'producto',
            'cliente',
            'vendedor',
            'gerenteValidador',
        ])->findOrFail($ventaId);

        // Cada destinatario recibe su propia versión del correo:
        // el vendedor, el producto vendido y los datos del comprador;
        // el comprador, el correo del vendedor y cómo contactarlo.
        $envios = [
            'vendedor' => $ventaValidada->vendedor,
            'comprador' => $ventaValidada->cliente,
        ];

        foreach ($envios as $tipo => $destinatario) {
            if (! $destinatario?->email) {
                continue;
            }

            try {
                Mail::to($destinatario->email)->send(
                    new VentaRegistradaMail($ventaValidada, $tipo)
                );

                Log::channel('ventas')->info(
                    'Correo de venta validada enviado',
                    [
                        'venta_id' => $ventaValidada->id,
                        'tipo' => $tipo,
                        'destinatario_id' => $destinatario->id,
                        'destinatario_email' => $destinatario->email,
                        'gerente_id' => $gerenteId,
                    ]
                );
            } catch (\Throwable $e) {
                Log::channel('ventas')->error(
                    'Error al enviar correo de venta validada',
                    [
                        'venta_id' => $ventaValidada->id,
                        'tipo' => $tipo,
                        'destinatario_id' => $destinatario->id,
                        'destinatario_email' => $destinatario->email,
                        'error' => $e->getMessage(),
                    ]
                );
            }
        }

        return redirect()
            ->route('ventas.show', $ventaValidada)
            ->with(
                'success',
                'La venta fue validada. Se procesaron los correos de confirmación.'
            );
    }

    public function destroy(Venta $venta): RedirectResponse
    {
        $this->authorize('delete', $venta);

        $ventaId = $venta->id;

        DB::transaction(function () use ($ventaId) {
            $ventaActual = Venta::whereKey($ventaId)
                ->lockForUpdate()
                ->firstOrFail();

            $producto = Producto::whereKey(
                $ventaActual->producto_id
            )->lockForUpdate()->firstOrFail();

            $producto->increment('existencia', 1);

            $ventaActual->delete();
        });

        Log::channel('ventas')->info('Venta eliminada', [
            'venta_id' => $ventaId,
            'user_id' => request()->user()->id,
            'ip' => request()->ip(),
        ]);

        return redirect()
            ->route('ventas.index')
            ->with('success', 'Venta eliminada y existencias restauradas.');
    }
}
