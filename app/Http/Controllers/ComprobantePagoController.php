<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ComprobantePagoController extends Controller
{
    public function store(Request $request, Venta $venta): RedirectResponse
    {
        $this->authorize('subirComprobante', $venta);

        $datos = $request->validate([
            'comprobante' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $archivo = $datos['comprobante'];

        $nombreSeguro = Str::uuid() . '.' . $archivo->extension();

        $ruta = $archivo->storeAs(
            'comprobantes',
            $nombreSeguro,
            'local'
        );

        $comprobanteAnterior = $venta->comprobante;

        $venta->comprobante()->updateOrCreate(
            ['venta_id' => $venta->id],
            [
                'ruta' => $ruta,
                'nombre_original' => $archivo->getClientOriginalName(),
                'tipo_mime' => $archivo->getMimeType(),
                'tamano' => $archivo->getSize(),
            ]
        );

        if ($comprobanteAnterior && $comprobanteAnterior->ruta !== $ruta) {
            Storage::disk('local')->delete($comprobanteAnterior->ruta);
        }

        return back()->with(
            'success',
            'Comprobante de pago cargado correctamente.'
        );
    }

    public function download(Venta $venta): StreamedResponse
    {
        $this->authorize('verComprobante', $venta);

        $comprobante = $venta->comprobante;

        abort_unless($comprobante, 404, 'La venta no tiene comprobante.');

        abort_unless(
            Storage::disk('local')->exists($comprobante->ruta),
            404,
            'El archivo no está disponible.'
        );

        return Storage::disk('local')->download(
            $comprobante->ruta,
            $comprobante->nombre_original
        );
    }
}
