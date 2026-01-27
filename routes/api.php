<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Events\NuevoMensajeForo;

use App\Http\Controllers\ForoController;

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