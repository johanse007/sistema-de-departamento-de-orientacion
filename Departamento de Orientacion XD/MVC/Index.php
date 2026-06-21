<?php
session_start();

require_once 'controllers/AuthController.php';

$controlador = new AuthController();

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'login':
        $controlador->login();
        break;
    case 'logout':
        $controlador->logout();
        break;
    case 'recuperar':
        $controlador->mostrarRecuperar();
        break;
    case 'enviar_enlace':
        $controlador->procesarRecuperar();
        break;
    case 'restablecer':
        $controlador->mostrarRestablecer();
        break;
    case 'guardar_clave':
        $controlador->procesarRestablecer();
        break;
    case 'index':
    default:
        $controlador->index();
        break;
}
?>