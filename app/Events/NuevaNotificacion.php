<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NuevaNotificacion implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $tipo;    // 'mensaje', 'multa', 'asamblea', 'pago'
    public $titulo;  // Ej: "Nueva Multa Registrada"
    public $detalle; // Ej: "Multa por ruido excesivo en Depa 101"
    public $url;     // Ej: "/multas/5" (A donde te llevará al hacer clic)

    public function __construct($tipo, $titulo, $detalle, $url = '#')
    {
        $this->tipo = $tipo;
        $this->titulo = $titulo;
        $this->detalle = $detalle;
        $this->url = $url;
    }

    public function broadcastOn()
    {
        // Canal general para notificaciones del usuario (por ahora global para probar)
        return new Channel('notificaciones-generales');
    }

    public function broadcastAs()
    {
        return 'notificacion-recibida';
    }
}