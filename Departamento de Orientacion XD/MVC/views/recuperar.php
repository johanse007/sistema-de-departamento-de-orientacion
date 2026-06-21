<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - Departamento de Orientación</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="recovery-body">
    <div class="recovery-wrapper">
        <header class="recovery-header">
            <h1 class="recovery-title">Recuperación de Contraseña</h1>
            <p class="recovery-subtitle">Ingresa tu correo institucional para enviarte un enlace de recuperación.</p>
        </header>

        <main class="recovery-main">
            <!-- Mensajes de Alerta del Servidor -->
            <?php if (!empty($error_backend)): ?>
                <div class="error-box error-backend" style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px;">
                    <strong>Error:</strong> <?php echo htmlspecialchars($error_backend); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($exito_backend)): ?>
                <div class="success-box success-backend" style="color: green; border: 1px solid green; padding: 10px; margin-bottom: 15px;">
                    <strong>Éxito:</strong> <?php echo htmlspecialchars($exito_backend); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['diagnostico_email'])): ?>
                <div class="diagnostico-info">
                    <strong [MODO DIAGNÓSTICO] Correo Simulado:</strong><br>
                    <p><strong>Para:</strong> <?php echo htmlspecialchars($_SESSION['diagnostico_email']['nombre']); ?> (<em><?php echo htmlspecialchars($_SESSION['diagnostico_email']['destinatario']); ?></em>)</p>
                    <p><strong>Asunto:</strong> Restablecer Contraseña - Departamento de Orientación</p>
                    <p>Hola, has solicitado restablecer tu contraseña. Haz clic en el siguiente enlace:</p>
                        <a href="<?php echo $_SESSION['diagnostico_email']['enlace']; ?>" class="btn btn-primary">Restablecer mi Contraseña</a>
                    </p>
                </div>
            <?php endif; ?>

            <!-- Formulario de Solicitud -->
            <form id="formulario-recuperar" class="recovery-form" action="index.php?action=enviar_enlace" method="POST" autocomplete="off">
                <div class="form-group">
                    <label for="correo" class="form-label">Correo Electrónico:</label><br>
                    <input type="email" id="correo" name="correo" class="form-input" placeholder="Ej: carlos.mendoza@orientacion.com">
                </div>
                <br>
                <div class="form-actions">
                    <button type="submit" class="btn-submit">Enviar Enlace</button>
                    <a href="index.php" class="btn-cancel" text-decoration: none;">Volver al Login</a>
                </div>
            </form>
        </main>
    </div>

    <!-- Validación Frontend en JavaScript -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const formulario = document.getElementById("formulario-recuperar");
            const campoCorreo = document.getElementById("correo");

            if (formulario && campoCorreo) {
                formulario.addEventListener("submit", function(evento) {
                    const correoVal = campoCorreo.value.trim();
                    if (correoVal === "") {
                        evento.preventDefault();
                        alert("Por favor, introduce tu correo electrónico.");
                    }
                });
            }
        });
    </script>
</body>
</html> 