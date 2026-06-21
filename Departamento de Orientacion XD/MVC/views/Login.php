<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Departamento de Orientación</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="login-body">
    <div class="login-wrapper">
        <header class="login-header">
            <img src="assets/logo.png" alt="logo del departamento" class="login-logo">
            <h1 class="login-title">Departamento de Orientación.</h1>
            <p class="login-subtitle">Introduce tus credenciales para acceder al panel de gestión.</p>
        </header>

        <main class="login-main">
            <?php if (!empty($_SESSION['mensaje_exito_login'])): ?>
                <div class="success-box success-backend">
                    <p class="success-box-text"><?php echo htmlspecialchars($_SESSION['mensaje_exito_login']); unset($_SESSION['mensaje_exito_login']); ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_backend)): ?>
                <div class="error-box error-backend">
                    <strong class="error-box-title">Error del Servidor:</strong> 
                    <p class="error-box-text"><?php echo htmlspecialchars($error_backend); ?></p>
                </div>
            <?php endif; ?>

            <div id="contenedor-errores-js" class="error-box error-frontend">
                <strong class="error-box-title">Errores del formulario:</strong>
                <ul id="lista-errores-js" class="error-list"></ul>
            </div>

            <form id="formulario-login" class="login-form" action="index.php?action=login" method="POST" autocomplete="off">
                <div class="form-group">
                    <label for="usuario" class="form-label">Nombre de Usuario:</label>
                    <input type="text" id="usuario" name="usuario" class="form-input" placeholder="Ej: admin" autofocus>
                </div>
                
                <div class="form-group">
                    <label for="clave" class="form-label">Contraseña:</label>
                    <input type="password" id="clave" name="clave" class="form-input" placeholder="Escribe tu contraseña">
                </div>
                
                <div class="form-recovery-link">
                    <a href="index.php?action=recuperar" class="link-recuperar">¿Olvidaste tu contraseña?</a>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit">Iniciar session</button>
                </div>
            </form>

        </main>
    </div>

    <script src="js/validaciones.js"></script>

    <?php if (!empty($error_backend)): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                if (typeof window.mostrarGlobo === "function") {
                    window.mostrarGlobo("<?php echo addslashes($error_backend); ?>", "error");
                }
            });
        </script>
    <?php endif; ?>
</body>
</html>
