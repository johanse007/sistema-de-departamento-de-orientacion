<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - Departamento de Orientación</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="reset-body">
    <div class="reset-wrapper">
        <header class="reset-header">
            <h1 class="reset-title">Establecer Nueva Contraseña</h1>
            <p class="reset-subtitle">Ingresa y confirma tu nueva contraseña de acceso.</p>
        </header>

        <main class="reset-main">
            <?php if (!empty($error_backend)): ?>
                <div class="error-box error-backend" style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px;">
                    <strong>Error:</strong> <?php echo htmlspecialchars($error_backend); ?>
                </div>
            <?php endif; ?>

            <form id="formulario-restablecer" class="reset-form" action="index.php?action=guardar_clave" method="POST" autocomplete="off">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <div class="form-group">
                    <label for="nueva_clave" class="form-label">Nueva Contraseña:</label><br>
                    <input type="password" id="nueva_clave" name="nueva_clave" class="form-input" placeholder="Mínimo 4 caracteres">
                </div>
                <br>
                <div class="form-group">
                    <label for="confirmar_clave" class="form-label">Confirmar Contraseña:</label><br>
                    <input type="password" id="confirmar_clave" name="confirmar_clave" class="form-input" placeholder="Repite tu contraseña">
                </div>
                <br>
                <div class="form-actions">
                    <button type="submit" class="btn-submit">Guardar Nueva Contraseña</button>
                </div>
            </form>
        </main>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const formulario = document.getElementById("formulario-restablecer");
            const campoClave = document.getElementById("nueva_clave");
            const campoConfirmar = document.getElementById("confirmar_clave");

            if (formulario && campoClave && campoConfirmar) {
                formulario.addEventListener("submit", function(evento) {
                    const claveVal = campoClave.value.trim();
                    const confirmarVal = campoConfirmar.value.trim();

                    let errores = [];

                    if (claveVal === "") {
                        errores.push("La nueva contraseña no puede estar vacía.");
                    } else if (claveVal.length < 4) {
                        errores.push("La contraseña debe tener al menos 4 caracteres.");
                    }

                    if (claveVal !== confirmarVal) {
                        errores.push("Las contraseñas no coinciden.");
                    }

                    if (errores.length > 0) {
                        evento.preventDefault();
                        alert(errores.join("\n"));
                    }
                });
            }
        });
    </script>
</body>
</html>