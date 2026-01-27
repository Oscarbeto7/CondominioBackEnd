<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast; 
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// Agregue "implements ShouldBroadcast" le dice a Laravel: "Este evento debe salir por el WebSocket"
class NuevoMensajeForo implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $mensaje;
    public $usuario;

    // Recibimos el mensaje y el usuario que lo envía
    public function __construct($usuario, $mensaje)
    {
        $this->usuario = $usuario;
        $this->mensaje = $mensaje;
    }

    // Definimos el nombre del canal. Todos los que estén "suscritos" a 'foro-comunidad' recibirán el mensaje.
    public function broadcastOn()
    {
        return new Channel('foro-comunidad');
    }
    
    // Nombre del evento para escucharlo en el frontend
    public function broadcastAs()
    {
        return 'nuevo-mensaje';
    }
}