<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Events\NuevoMensajeForo;

use App\Http\Controllers\ForoController;

use App\Http\Controllers\AuthController; 
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('/probar-socket', function () {
    // Disparamos el evento con datos falsos
    event(new NuevoMensajeForo('Vecino 101', '¡Hola a todos! ¿Alguien ha visto mi gato?'));
    return 'Evento enviado al socket!';
});


Route::post('/enviar-mensaje-foro', [ForoController::class, 'enviarMensaje']);

use App\Events\NuevaNotificacion;

Route::get('/probar-notificacion/{tipo}', function ($tipo) {
    switch ($tipo) {
        case 'multa':
            event(new NuevaNotificacion('multa', '¡Nueva Multa!', 'Se ha registrado una multa por $500.00 en tu departamento.', '/multas'));
            break;
        case 'asamblea':
            event(new NuevaNotificacion('asamblea', 'Asamblea Extraordinaria', 'Recordatorio: Asamblea de vecinos este viernes a las 8:00 PM.', '/asambleas'));
            break;
        case 'pago':
            event(new NuevaNotificacion('pago', 'Pago Atrasado', 'Tu pago de mantenimiento de Enero está vencido.', '/pagos'));
            break;
        case 'mensaje':
            event(new NuevaNotificacion('mensaje', 'Nuevo Mensaje Privado', 'La administración te ha enviado un mensaje.', '/foro'));
            break;
    }
    return "Notificación de tipo [$tipo] enviada al WebSocket.";
});

Route::post('/registro', [AuthController::class, 'registro']);
Route::get('/verificar-correo/{email}', [AuthController::class, 'verificarCorreo']); 

Route::post('/login', [AuthController::class, 'login']);

Route::post('/recuperar-password', [AuthController::class, 'enviarCodigoRecuperacion']);

Route::post('/restablecer-password', [AuthController::class, 'restablecerPassword']);





