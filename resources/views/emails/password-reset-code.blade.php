<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
        }

        .content {
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
            margin-top: 20px;
        }

        .code {
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 5px;
            color: #007bff;
            margin: 20px 0;
        }

        .warning {
            color: #d9534f;
            font-size: 12px;
            margin-top: 15px;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #999;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Recuperación de Contraseña</h1>
        </div>

        <div class="content">
            <p>Hola {{ $userName }},</p>

            <p>Solicitaste recuperar tu contraseña. Usa el siguiente código para continuar:</p>

            <div class="code">{{ $code }}</div>

            <p>Este código expira en 10 minutos. Si no solicitaste este cambio, por favor ignora este mensaje.</p>

            <div class="warning">
                ⚠️ <strong>Por seguridad:</strong> Nunca compartas este código con nadie. Nuestro equipo nunca te pedirá
                este código.
            </div>
        </div>

        <div class="footer">
            <p>© {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.</p>
        </div>
    </div>
</body>

</html>
