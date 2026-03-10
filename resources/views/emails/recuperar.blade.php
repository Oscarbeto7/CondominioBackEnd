<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; padding: 20px; color: #333; text-align: center;">
    <h2>Recuperación de Contraseña 🔒</h2>
    <p>Hemos recibido una solicitud para restablecer tu contraseña en <b>Tu-Condominio</b>.</p>
    <p>Tu código de seguridad de 6 dígitos es:</p>

    <div style="background-color: #f3f4f6; border: 2px dashed #cbd5e1; padding: 15px; font-size: 24px; font-weight: bold; letter-spacing: 5px; color: #2563eb; width: fit-content; margin: 20px auto; border-radius: 8px;">
        {{ $codigo }}
    </div>

    <p style="color: #555; font-size: 14px;">Este código expirará en 15 minutos.</p>
    <p style="margin-top: 30px; font-size: 12px; color: #999;">Si no solicitaste este cambio, ignora este correo. Tu cuenta está segura.</p>
</body>
</html>