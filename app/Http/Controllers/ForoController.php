<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mensaje;
use App\Events\NuevoMensajeForo;
use Carbon\Carbon;

class ForoController extends Controller
{
    public function enviarMensaje(Request $request)
    {
        // 1. Validamos que envíen un mensaje
        $request->validate([
            'mensaje' => 'required|string',
        ]);

        // 2. Guardamos en la Base de Datos
        $nuevoMensaje = Mensaje::create([
            'remitente' => 1,
            'destinatario' => 2,
            'id_depaa' => 1,     // <--- CAMBIADO A MINÚSCULAS
            'id_depab' => 1,     // <--- CAMBIADO A MINÚSCULAS
            'mensaje' => $request->mensaje,
            'fecha' => Carbon::now()
        ]);

        // 3. Emitimos el evento al WebSocket
        // Enviamos el nombre "Juan" y el mensaje real
        event(new NuevoMensajeForo('Juan Pérez', $nuevoMensaje->mensaje));

        return response()->json(['status' => 'Mensaje enviado!', 'data' => $nuevoMensaje]);
    }
}