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

    public function __construct(
        public Venta $venta
    ) {
        $this->venta->loadMissing([
            'producto',
            'cliente',
            'vendedor',
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmación de compra - Mercado Nova'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.venta-registrada'
        );
    }
}
