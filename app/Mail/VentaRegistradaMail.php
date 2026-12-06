<?php

namespace App\Mail;

use App\Models\Venta;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VentaRegistradaMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  string  $destinatario  'vendedor' o 'comprador': define el contenido del correo.
     */
    public function __construct(
        public Venta $venta,
        public string $destinatario = 'comprador'
    ) {
        $this->venta->loadMissing([
            'producto',
            'cliente',
            'vendedor',
            'gerenteValidador',
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->destinatario === 'vendedor'
                ? 'Vendiste un producto - Mercado Nova'
                : 'Tu compra fue validada - Mercado Nova'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: $this->destinatario === 'vendedor'
                ? 'emails.venta-vendedor'
                : 'emails.venta-comprador'
        );
    }
}
