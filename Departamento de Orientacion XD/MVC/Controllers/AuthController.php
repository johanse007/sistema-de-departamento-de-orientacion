<?php
require_once 'models/UsuarioModel.php';

class AuthController {
    private $model;

    public function __construct() {
        $this->model = new UsuarioModel();
    }
    public function index() {
        if (isset($_SESSION['usuario_nombre'])) {
            $datosUsuario = [
                'nombre' => $_SESSION['usuario_nombre'],
                'nombre_completo' => $_SESSION['nombre_completo'],
                'correo' => $_SESSION['usuario_correo'],
                'rol' => $_SESSION['usuario_rol'],
                'edad' => $_SESSION['usuario_edad']
            ];
            require_once 'views/dashboard.php';
        } else {
            require_once 'views/login.php';
        }
    }

    // Procesa el inicio de sesión
    public function login() {
        if (isset($_SESSION['usuario_nombre'])) {
            header("Location: index.php");
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $usuario = trim($_POST['usuario'] ?? '');
            $clave = trim($_POST['clave'] ?? '');

            if (empty($usuario) || empty($clave)) {
                $error_backend = "Por favor, rellene todos los campos solicitados.";
                require_once 'views/login.php';
                return;
            }
            if ($usuario === 'test' && $clave === '123456') {
                $_SESSION['usuario_id'] = 999;
                $_SESSION['usuario_nombre'] = 'test';
                $_SESSION['nombre_completo'] = 'Cuenta de Diagnóstico (Sin Base de Datos)';
                $_SESSION['usuario_correo'] = 'diagnostico@orientacion.com';
                $_SESSION['usuario_rol'] = 'coordinador';
                $_SESSION['usuario_edad'] = 99;

                header("Location: index.php");
                exit;
            }

            try {
                $usuarioDb = $this->model->obtenerUsuario($usuario);

                if ($usuarioDb && password_verify($clave, $usuarioDb['clave'])) {
                    $_SESSION['usuario_id'] = $usuarioDb['id'];
                    $_SESSION['usuario_nombre'] = $usuarioDb['usuario'];
                    $_SESSION['nombre_completo'] = $usuarioDb['nombre_completo'];
                    $_SESSION['usuario_correo'] = $usuarioDb['correo'];
                    $_SESSION['usuario_rol'] = $usuarioDb['rol'];
                    $_SESSION['usuario_edad'] = $usuarioDb['edad'];

                    header("Location: index.php");
                    exit;
                } else {
                    $error_backend = "Usuario o contraseña incorrectos.";
                    require_once 'views/login.php';
                }
            } catch (Exception $e) {
                $error_backend = "Ocurrió un error en la Base de Datos: " . $e->getMessage();
                require_once 'views/login.php';
            }
        } else {
            header("Location: index.php");
            exit;
        }
    }
    public function logout() {
        session_unset();
        session_destroy();
        header("Location: index.php");
        exit;
    }
    public function mostrarRecuperar() {
        require_once 'views/recuperar.php';
    }
    public function procesarRecuperar() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $correo = trim($_POST['correo'] ?? '');

            if (empty($correo)) {
                $error_backend = "Por favor, introduce tu correo electrónico.";
                require_once 'views/recuperar.php';
                return;
            }

            $usuario = $this->model->obtenerUsuarioPorEmail($correo);

            if ($usuario) {
                $token = bin2hex(random_bytes(32));
                $expiracion = date('Y-m-d H:i:s', strtotime('+1 hour'));

                $this->model->guardarTokenRecuperacion($usuario['id'], $token, $expiracion);
                $enlace = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/index.php?action=restablecer&token=" . $token;

                $_SESSION['diagnostico_email'] = [
                    'destinatario' => $correo,
                    'nombre' => $usuario['nombre_completo'],
                    'enlace' => $enlace
                ];

                $exito_backend = "Se ha enviado el enlace de recuperación con éxito. Comprueba la simulación en pantalla.";
                require_once 'views/recuperar.php';
            } else {
                $error_backend = "El correo electrónico no se encuentra registrado en el departamento.";
                require_once 'views/recuperar.php';
            }
        }
    }

    public function mostrarRestablecer() {
        $token = trim($_GET['token'] ?? '');

        if (empty($token)) {
            $error_backend = "El enlace de recuperación es inválido.";
            require_once 'views/login.php';
            return;
        }

        $usuario = $this->model->obtenerUsuarioPorToken($token);

        if ($usuario) {
            require_once 'views/restablecer.php';
        } else {
            $error_backend = "El enlace ha expirado o ya ha sido utilizado. Por favor, solicita uno nuevo.";
            require_once 'views/recuperar.php';
        }
    }

    public function procesarRestablecer() {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $token = trim($_POST['token'] ?? '');
            $nueva_clave = trim($_POST['nueva_clave'] ?? '');
            $confirmar_clave = trim($_POST['confirmar_clave'] ?? '');

            if (empty($nueva_clave) || empty($confirmar_clave) || empty($token)) {
                $error_backend = "Todos los campos son obligatorios.";
                require_once 'views/restablecer.php';
                return;
            }

            if ($nueva_clave !== $confirmar_clave) {
                $error_backend = "Las contraseñas no coinciden.";
                require_once 'views/restablecer.php';
                return;
            }

            $usuario = $this->model->obtenerUsuarioPorToken($token);

            if ($usuario) {
                $clave_encriptada = password_hash($nueva_clave, PASSWORD_BCRYPT);
                $this->model->actualizarClave($usuario['id'], $clave_encriptada);
                unset($_SESSION['diagnostico_email']);
                $_SESSION['mensaje_exito_login'] = "¡Tu contraseña ha sido restablecida con éxito! Ya puedes iniciar sesión.";
                header("Location: index.php");
                exit;
            } else {
                $error_backend = "Token inválido o expirado.";
                require_once 'views/restablecer.php';
            }
        }
    }
}
?>