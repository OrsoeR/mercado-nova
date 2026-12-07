<?php

namespace App\Console\Commands;

use App\Models\Venta;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class ProbarCorreoMercadoNova extends Command
{
    protected $signature = 'correo:probar {venta_id} {destinatario}';

    protected $description = 'Prueba el envío de correo de Mercado Nova';

    public function handle()
    {
        $venta = Venta::find($this->argument('venta_id'));

        if (!$venta) {
            $this->error('La venta no existe .');
            return self::FAILURE;
        }

        try {
            Mail::send(
                'emails.prueba-correo',
                ['venta' => $venta],
                function ($message) {
                    $message->to($this->argument('destinatario'))
                        ->subject('Prueba de correo - Mercado Nova');
                }
            );

            $this->info('Correo de prueba enviado correctamente .');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Error al enviar: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
