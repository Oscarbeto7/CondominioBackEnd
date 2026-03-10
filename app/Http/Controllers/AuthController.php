<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\Usuario;
use App\Mail\VerificarCorreo;
use App\Mail\RecuperarPassword;

class AuthController extends Controller
{
    public function registro(Request $request)
    {
        // 1. Validar que nos manden todo lo necesario
        $request->validate([
            'nombre' => 'required|string',
            'apellido_p' => 'required|string',
            'celular' => 'required|numeric',
            'email' => 'required|email|unique:usuarios,email',
            'pass' => 'required|string|min:6'
        ]);

        // Iniciamos una transacción (Si algo falla, no se guarda nada a medias)
        DB::beginTransaction();

        try {
            // 2. Crear primero a la Persona
            $idPersona = DB::table('personas')->insertGetId([
                'nombre' => $request->nombre,
                'apellido_p' => $request->apellido_p,
                'celular' => $request->celular,
                'activo' => true
            ]);

            // 3. Crear al Usuario (y encriptar la contraseña con Hash)
            $usuario = Usuario::create([
                'id_persona' => $idPersona,
                'email' => $request->email,
                'pass' => Hash::make($request->pass), // <--- Seguridad máxima
                'rol' => 'vecino'
            ]);

            // 4. Enviar el correo usando Google SMTP
            Mail::to($usuario->email)->send(new VerificarCorreo($request->nombre, $usuario->email));

            DB::commit(); // Confirmar que todo salió bien

            return response()->json([
                'mensaje' => 'Registro exitoso. Por favor revisa tu correo para confirmar tu cuenta.'
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack(); // Deshacer si hubo error
            return response()->json(['error' => 'Hubo un error al registrar: ' . $e->getMessage()], 500);
        }
    }

    public function verificarCorreo($email)
    {
        // 1. Buscamos al usuario por su correo
        $usuario = Usuario::where('email', $email)->first();

        // Si no existe, mandamos error
        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        // Si ya estaba verificado antes, avisamos que todo está bien
        if ($usuario->email_verified_at) {
            return response()->json(['mensaje' => 'El correo ya estaba verificado'], 200);
        }

        // 2. Si es nuevo, le ponemos la fecha y hora actual y guardamos
        $usuario->email_verified_at = now();
        $usuario->save();

        return response()->json(['mensaje' => 'Correo verificado exitosamente'], 200);
    }

    public function login(Request $request)
    {
        // 1. Validar lo que envía el usuario
        $request->validate([
            'email' => 'required|email',
            'pass' => 'required|string'
        ]);

        // 2. Buscar al usuario por correo
        $usuario = Usuario::where('email', $request->email)->first();

        // 3. Verificar si existe y si la contraseña coincide
        if (!$usuario || !Hash::check($request->pass, $usuario->pass)) {
            return response()->json(['error' => 'Correo o contraseña incorrectos'], 401);
        }

        // 4. Verificar si ya confirmó su correo (¡Súper importante!)
        if (!$usuario->email_verified_at) {
            return response()->json(['error' => 'Debes verificar tu correo antes de iniciar sesión. Revisa tu bandeja de entrada.'], 403);
        }

        // 
        $usuario->tokens()->delete(); // Esto cierra sesión en otros dispositivos
        $token = $usuario->createToken('auth_token')->plainTextToken;

        // 6. Devolvemos el token y los datos del usuario
        return response()->json([
            'mensaje' => 'Inicio de sesión exitoso',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'usuario' => [
                'email' => $usuario->email,
                'rol' => $usuario->rol
            ]
        ], 200);

        
    }

    public function enviarCodigoRecuperacion(Request $request)
    {
        // 1. Validar que nos manden un correo
        $request->validate([
            'email' => 'required|email'
        ]);

        // 2. Buscar al usuario
        $usuario = Usuario::where('email', $request->email)->first();

        if (!$usuario) {
            return response()->json(['error' => 'No encontramos ninguna cuenta con ese correo.'], 404);
        }

        // 3. Generar un código aleatorio de 6 dígitos
        $codigo = rand(100000, 999999);

        // 4. Guardar el código y la hora de expiración
        $usuario->codigo_recuperacion = $codigo;
        $usuario->codigo_expira_at = now()->addMinutes(15);
        $usuario->save();

        // 5. Enviar el correo con el código
        Mail::to($usuario->email)->send(new RecuperarPassword($codigo));

        return response()->json([
            'mensaje' => 'Te hemos enviado un código de 6 dígitos a tu correo.'
        ], 200);
    }

    public function restablecerPassword(Request $request)
    {
        // 1. Validar que nos manden los 3 datos necesarios
        $request->validate([
            'email' => 'required|email',
            'codigo' => 'required|string',
            'nueva_pass' => 'required|string|min:6'
        ]);

        $usuario = Usuario::where('email', $request->email)->first();

        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado.'], 404);
        }

        // 2. Verificar que el código sea correcto
        if ($usuario->codigo_recuperacion !== $request->codigo) {
            return response()->json(['error' => 'El código es incorrecto.'], 400);
        }

        // 3. Verificar que el código no haya expirado
        if (now()->greaterThan($usuario->codigo_expira_at)) {
            return response()->json(['error' => 'El código ha expirado. Solicita uno nuevo.'], 400);
        }

        // 4.Cambiamos la contraseña y limpiamos el código para que no se reause
        $usuario->pass = Hash::make($request->nueva_pass);
        $usuario->codigo_recuperacion = null;
        $usuario->codigo_expira_at = null;
        $usuario->save();

        return response()->json(['mensaje' => 'Contraseña actualizada exitosamente.'], 200);
    }

}