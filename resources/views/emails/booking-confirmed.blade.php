<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de Cita</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { width: 90%; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .header { font-size: 24px; color: #333; }
        .content { margin-top: 20px; }
        .content p { margin-bottom: 10px; }
        .footer { margin-top: 30px; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="header">¡Tu cita ha sido confirmada!</h1>
        <div class="content">
            <p>Hola, {{ $booking->user->name }}!</p>
            <p>Tu cita para el servicio de <strong>{{ $booking->service->name }}</strong> ha sido confirmada con éxito.</p>
            <p><strong>Detalles de la cita:</strong></p>
            <ul>
                <li>Día: {{ \Carbon\Carbon::parse($booking->start_time)->format('l, d \d\e F \d\e Y') }}</li>
                <li>Hora: De {{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }} a {{ \Carbon\Carbon::parse($booking->end_time)->format('h:i A') }}</li>
            </ul>
            <p>¡Te esperamos!</p>
        </div>
        <div class="footer">
            <p>Este es un correo automático. Por favor, no respondas.</p>
        </div>
    </div>
</body>
</html>