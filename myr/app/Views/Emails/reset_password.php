<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Recuperación de Contraseña</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔐 Recuperación de Contraseña</h1>
    </div>
    
    <div class="content">
        <p>Hola,</p>
        
        <p>Has solicitado recuperar tu contraseña. Para continuar con el proceso, haz clic en el siguiente botón:</p>
        
        <div style="text-align: center;">
            <a href="<?= $reset_link ?>" class="button">
                🔑 Restablecer Contraseña
            </a>
        </div>
        
        <p>O copia y pega este enlace en tu navegador:</p>
        <p style="word-break: break-all; background: #fff; padding: 15px; border-radius: 5px; border: 1px solid #ddd;">
            <?= $reset_link ?>
        </p>
        
        <div class="warning">
            <strong>⚠️ Importante:</strong> Este enlace expirará en 1 hora por motivos de seguridad.
            Si no solicitaste este cambio, puedes ignorar este mensaje.
        </div>
        
        <p>Si tienes problemas para acceder al enlace, contáctanos para obtener ayuda.</p>
        
        <p>Saludos,<br>El equipo de soporte</p>
    </div>
    
    <div class="footer">
        <p>Este es un mensaje automático, por favor no respondas a este email.</p>
        <p>© <?= date('Y') ?> Tu Sistema. Todos los derechos reservados.</p>
    </div>
</body>
</html>