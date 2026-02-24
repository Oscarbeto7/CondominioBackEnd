<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; padding: 20px; color: #333;">
    <h2>¡Hola, {{ $nombre }}! 👋</h2>
    <p>Gracias por registrarte en el sistema <b>Tu-Condominio</b>.</p>
    <p>Para poder iniciar sesión y participar en el foro, necesitamos verificar que este es tu correo real.</p>
    
    <a href="http://localhost:5173/confirmar-correo/{{ $email }}" 
       style="display: inline-block; padding: 10px 20px; background-color: #2563eb; color: white; text-decoration: none; border-radius: 5px; margin-top: 15px;">
        Confirmar mi correo
    </a>
    
    <p style="margin-top: 30px; font-size: 12px; color: #777;">Si tú no creaste esta cuenta, puedes ignorar este correo.</p>
</body>
</html>