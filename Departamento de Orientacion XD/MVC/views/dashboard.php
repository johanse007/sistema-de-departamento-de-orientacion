<?php
if (!isset($_SESSION['usuario_nombre'])) {
    header("Location: index.php");
    exit;
}
$section = $_GET['section'] ?? 'inicio';
$user_tab = $_GET['tab'] ?? 'habilitados';

require_once 'config/conexion.php';
$db = Conexion::conectar();

// Variables para control de alertas flotantes en el módulo
$mensaje_registro = '';
$error_registro = '';

// Variables para el control de edición de estudiantes
$edit_mode = false;
$estudiante_editar = null;

// Variables para el control de edición de usuarios
$edit_user_mode = false;
$usuario_editar = null;

$stats = [
    'especialistas_totales'  => 0,
    'especialistas_activos'  => 0,
    'estudiantes_nd_totales' => 0,
    'estudiantes_nd_activos' => 0,
    'sesiones_totales'       => 0,
    'sesiones_realizadas'    => 0,
    'casos_atendidos'        => 0,
    'casos_totales'          => 0
];

$estudiantesList = [];
$usuariosHabilitados = [];
$usuariosInhabilitados = [];

if (isset($_GET['delete_id']) && $section === 'estudiantes') {
    $delete_id = (int)$_GET['delete_id'];
    try {
        $stmtDel = $db->prepare("DELETE FROM estudiantes_nd WHERE id = :id");
        $stmtDel->bindParam(':id', $delete_id, PDO::PARAM_INT);
        if ($stmtDel->execute()) {
            $mensaje_registro = "Estudiante eliminado correctamente de la base de datos.";
        } else {
            $error_registro = "No se pudo eliminar al estudiante solicitado.";
        }
    } catch (PDOException $e) {
        $error_registro = "Error al intentar eliminar: " . $e->getMessage();
    }
}

if (isset($_GET['edit_id']) && $section === 'estudiantes') {
    $edit_id = (int)$_GET['edit_id'];
    try {
        $stmtEdit = $db->prepare("SELECT * FROM estudiantes_nd WHERE id = :id");
        $stmtEdit->bindParam(':id', $edit_id, PDO::PARAM_INT);
        $stmtEdit->execute();
        $estudiante_editar = $stmtEdit->fetch(PDO::FETCH_ASSOC);
        if ($estudiante_editar) {
            $edit_mode = true;
        } else {
            $error_registro = "El estudiante seleccionado no existe.";
        }
    } catch (PDOException $e) {
        $error_registro = "Error al cargar datos de edición: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_estudiante']) && $section === 'estudiantes') {
    $action = $_POST['action_estudiante'];
    $nombre = trim($_POST['nombre_estudiante'] ?? '');
    $tipo = $_POST['tipo_neurodivergencia'] ?? '';
    $edad = (int)($_POST['edad_estudiante'] ?? 0);
    $activo = isset($_POST['activo_estudiante']) ? 1 : 0;

    if (empty($nombre) || empty($tipo) || $edad <= 0) {
        $error_registro = "Todos los campos obligatorios deben rellenarse con valores válidos.";
    } else {
        try {
            if ($action === 'registrar') {
                $stmt = $db->prepare("INSERT INTO estudiantes_nd (nombre, tipo_neurodivergencia, edad, activo) VALUES (:nombre, :tipo, :edad, :activo)");
                $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
                $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
                $stmt->bindParam(':edad', $edad, PDO::PARAM_INT);
                $stmt->bindParam(':activo', $activo, PDO::PARAM_INT);

                if ($stmt->execute()) {
                    $mensaje_registro = "Estudiante neurodivergente registrado con éxito.";
                } else {
                    $error_registro = "No se pudieron guardar los datos del estudiante.";
                }
            } elseif ($action === 'actualizar') {
                $id = (int)($_POST['id_estudiante'] ?? 0);
                if ($id <= 0) {
                    $error_registro = "ID de estudiante no válido.";
                } else {
                    $stmtUp = $db->prepare("UPDATE estudiantes_nd SET nombre = :nombre, tipo_neurodivergencia = :tipo, edad = :edad, activo = :activo WHERE id = :id");
                    $stmtUp->bindParam(':nombre', $nombre, PDO::PARAM_STR);
                    $stmtUp->bindParam(':tipo', $tipo, PDO::PARAM_STR);
                    $stmtUp->bindParam(':edad', $edad, PDO::PARAM_INT);
                    $stmtUp->bindParam(':activo', $activo, PDO::PARAM_INT);
                    $stmtUp->bindParam(':id', $id, PDO::PARAM_INT);

                    if ($stmtUp->execute()) {
                        $mensaje_registro = "Datos del estudiante actualizados con éxito.";
                        $edit_mode = false;
                    } else {
                        $error_registro = "No se pudieron actualizar los datos del estudiante.";
                    }
                }
            }
        } catch (PDOException $e) {
            $error_registro = "Error en el sistema: " . $e->getMessage();
        }
    }
}

if (isset($_GET['disable_id']) && $section === 'usuarios') {
    $disable_id = (int)$_GET['disable_id'];
    if ($disable_id === (int)$_SESSION['usuario_id']) {
        $error_registro = "No puedes deshabilitar tu propia cuenta activa de usuario.";
    } else {
        try {
            $stmtDis = $db->prepare("UPDATE usuarios SET activo = 0 WHERE id = :id");
            $stmtDis->bindParam(':id', $disable_id, PDO::PARAM_INT);
            if ($stmtDis->execute()) {
                $mensaje_registro = "El usuario ha sido deshabilitado correctamente.";
            } else {
                $error_registro = "No se pudo cambiar el estado del usuario.";
            }
        } catch (PDOException $e) {
            $error_registro = "Error al intentar deshabilitar. Asegúrate de haber agregado la columna 'activo' a la tabla usuarios: " . $e->getMessage();
        }
    }
}

if (isset($_GET['enable_id']) && $section === 'usuarios') {
    $enable_id = (int)$_GET['enable_id'];
    try {
        $stmtEn = $db->prepare("UPDATE usuarios SET activo = 1 WHERE id = :id");
        $stmtEn->bindParam(':id', $enable_id, PDO::PARAM_INT);
        if ($stmtEn->execute()) {
            $mensaje_registro = "El usuario ha sido habilitado correctamente.";
        } else {
            $error_registro = "No se pudo habilitar al usuario solicitado.";
        }
    } catch (PDOException $e) {
        $error_registro = "Error al intentar habilitar: " . $e->getMessage();
    }
}

if (isset($_GET['edit_user_id']) && $section === 'usuarios') {
    $edit_user_id = (int)$_GET['edit_user_id'];
    try {
        $stmtEditU = $db->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmtEditU->bindParam(':id', $edit_user_id, PDO::PARAM_INT);
        $stmtEditU->execute();
        $usuario_editar = $stmtEditU->fetch(PDO::FETCH_ASSOC);
        if ($usuario_editar) {
            $edit_user_mode = true;
        } else {
            $error_registro = "El usuario seleccionado no existe.";
        }
    } catch (PDOException $e) {
        $error_registro = "Error al cargar datos del usuario: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_usuario']) && $section === 'usuarios') {
    $action_u = $_POST['action_usuario'];
    $username = trim($_POST['usuario_username'] ?? '');
    $nombre_completo = trim($_POST['usuario_nombre_completo'] ?? '');
    $correo = trim($_POST['usuario_correo'] ?? '');
    $rol = $_POST['usuario_rol'] ?? '';
    $edad = (int)($_POST['usuario_edad'] ?? 0);
    $clave = trim($_POST['usuario_clave'] ?? '');
    $activo = isset($_POST['usuario_activo']) ? 1 : 0;

    if (empty($username) || empty($nombre_completo) || empty($correo) || empty($rol) || $edad <= 0) {
        $error_registro = "Por favor, complete todos los campos obligatorios del usuario.";
    } else {
        try {
            if ($action_u === 'registrar') {
                if (empty($clave)) {
                    $error_registro = "La contraseña es obligatoria para nuevos usuarios.";
                } else {
                    $clave_hash = password_hash($clave, PASSWORD_BCRYPT);
                    $stmt = $db->prepare("INSERT INTO usuarios (usuario, clave, nombre_completo, correo, rol, edad, activo) VALUES (:usuario, :clave, :nombre_completo, :correo, :rol, :edad, :activo)");
                    $stmt->bindParam(':usuario', $username, PDO::PARAM_STR);
                    $stmt->bindParam(':clave', $clave_hash, PDO::PARAM_STR);
                    $stmt->bindParam(':nombre_completo', $nombre_completo, PDO::PARAM_STR);
                    $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
                    $stmt->bindParam(':rol', $rol, PDO::PARAM_STR);
                    $stmt->bindParam(':edad', $edad, PDO::PARAM_INT);
                    $stmt->bindParam(':activo', $activo, PDO::PARAM_INT);

                    if ($stmt->execute()) {
                        $mensaje_registro = "Nuevo usuario clínico registrado exitosamente.";
                    } else {
                        $error_registro = "No se pudieron guardar los datos del nuevo usuario.";
                    }
                }
            } elseif ($action_u === 'actualizar') {
                $id = (int)($_POST['id_usuario'] ?? 0);
                if ($id <= 0) {
                    $error_registro = "ID de usuario no válido.";
                } else {
                    if (!empty($clave)) {
                        $clave_hash = password_hash($clave, PASSWORD_BCRYPT);
                        $stmtUpU = $db->prepare("UPDATE usuarios SET usuario = :usuario, clave = :clave, nombre_completo = :nombre, correo = :correo, rol = :rol, edad = :edad, activo = :activo WHERE id = :id");
                        $stmtUpU->bindParam(':clave', $clave_hash, PDO::PARAM_STR);
                    } else {
                        $stmtUpU = $db->prepare("UPDATE usuarios SET usuario = :usuario, nombre_completo = :nombre, correo = :correo, rol = :rol, edad = :edad, activo = :activo WHERE id = :id");
                    }
                    $stmtUpU->bindParam(':usuario', $username, PDO::PARAM_STR);
                    $stmtUpU->bindParam(':nombre', $nombre_completo, PDO::PARAM_STR);
                    $stmtUpU->bindParam(':correo', $correo, PDO::PARAM_STR);
                    $stmtUpU->bindParam(':rol', $rol, PDO::PARAM_STR);
                    $stmtUpU->bindParam(':edad', $edad, PDO::PARAM_INT);
                    $stmtUpU->bindParam(':activo', $activo, PDO::PARAM_INT);
                    $stmtUpU->bindParam(':id', $id, PDO::PARAM_INT);

                    if ($stmtUpU->execute()) {
                        $mensaje_registro = "Datos del usuario clínico actualizados con éxito.";
                        $edit_user_mode = false;
                    } else {
                        $error_registro = "No se pudieron actualizar los datos del usuario.";
                    }
                }
            }
        } catch (PDOException $e) {
            $error_registro = "Error en el sistema de usuarios: " . $e->getMessage();
        }
    }
}

try {
    // 1. Especialistas - Intenta consultar 'activo' pero cae con elegancia si no existe la columna
    try {
        $stmtEspecialistas = $db->query("SELECT COUNT(*) as total, SUM(CASE WHEN activo = 1 THEN 1 ELSE 0 END) as activos FROM usuarios");
        $resEsp = $stmtEspecialistas->fetch(PDO::FETCH_ASSOC);
        $stats['especialistas_totales'] = $resEsp['total'] ?? 0;
        $stats['especialistas_activos'] = $resEsp['activos'] ?? 0;
    } catch (PDOException $e) {
        $stmtEspecialistas = $db->query("SELECT COUNT(*) as total FROM usuarios");
        $resEsp = $stmtEspecialistas->fetch(PDO::FETCH_ASSOC);
        $stats['especialistas_totales'] = $resEsp['total'] ?? 0;
        $stats['especialistas_activos'] = $resEsp['total'] ?? 0;
    }

    // 2. Estudiantes Neurodivergentes
    try {
        $stmtEstudiantes = $db->query("SELECT COUNT(*) as total, SUM(CASE WHEN activo = 1 THEN 1 ELSE 0 END) as activos FROM estudiantes_nd");
        $resEst = $stmtEstudiantes->fetch(PDO::FETCH_ASSOC);
        $stats['estudiantes_nd_totales'] = $resEst['total'] ?? 0;
        $stats['estudiantes_nd_activos'] = $resEst['activos'] ?? 0;
    } catch (PDOException $e) {
        $stats['estudiantes_nd_totales'] = 0;
        $stats['estudiantes_nd_activos'] = 0;
    }

    // 3. Sesiones de Orientación
    try {
        $stmtSesiones = $db->query("SELECT COUNT(*) as total, SUM(CASE WHEN estado = 'realizada' THEN 1 ELSE 0 END) as realizadas FROM sesiones_orientacion");
        $resSesiones = $stmtSesiones->fetch(PDO::FETCH_ASSOC);
        $stats['sesiones_totales'] = $resSesiones['total'] ?? 0;
        $stats['sesiones_realizadas'] = $resSesiones['realizadas'] ?? 0;
    } catch (PDOException $e) {
        $stats['sesiones_totales'] = 0;
        $stats['sesiones_realizadas'] = 0;
    }

    // 4. Casos Atendidos
    try {
        $stmtCasos = $db->query("SELECT COUNT(DISTINCT estudiante_id) as atendidos FROM sesiones_orientacion WHERE estado = 'realizada'");
        $casosAtendidos = $stmtCasos->fetch(PDO::FETCH_ASSOC)['atendidos'] ?? 0;
        $stats['casos_atendidos'] = $casosAtendidos;
        $stats['casos_totales'] = $stats['estudiantes_nd_totales'];
    } catch (PDOException $e) {
        $stats['casos_atendidos'] = 0;
        $stats['casos_totales'] = 0;
    }

} catch (Exception $e) {
    // Silenciar errores totales de calculo de tarjetas
}

try {
    $stmtList = $db->query("SELECT * FROM estudiantes_nd ORDER BY fecha_registro DESC");
    $estudiantesList = $stmtList->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $estudiantesList = [];
}

// Consultar listas de usuarios con tolerancia si no existe la columna 'activo'
try {
    $stmtHab = $db->query("SELECT * FROM usuarios WHERE activo = 1 ORDER BY fecha_registro DESC");
    $usuariosHabilitados = $stmtHab->fetchAll(PDO::FETCH_ASSOC);

    $stmtInhab = $db->query("SELECT * FROM usuarios WHERE activo = 0 ORDER BY fecha_registro DESC");
    $usuariosInhabilitados = $stmtInhab->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Si falla por falta de la columna 'activo', traemos todos como habilitados
    try {
        $stmtHab = $db->query("SELECT * FROM usuarios ORDER BY fecha_registro DESC");
        $usuariosHabilitados = $stmtHab->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $ex) {
        $usuariosHabilitados = [];
    }
    $usuariosInhabilitados = [];
}

// Porcentajes para las tarjetas sin riesgo de división por cero
$pct_especialistas = ($stats['especialistas_totales'] > 0) ? round(($stats['especialistas_activos'] / $stats['especialistas_totales']) * 100) : 0;
$pct_estudiantes   = ($stats['estudiantes_nd_totales'] > 0) ? round(($stats['estudiantes_nd_activos'] / $stats['estudiantes_nd_totales']) * 100) : 0;
$pct_sesiones      = ($stats['sesiones_totales'] > 0)       ? round(($stats['sesiones_realizadas'] / $stats['sesiones_totales']) * 100) : 0;
$pct_casos         = ($stats['casos_totales'] > 0)          ? round(($stats['casos_atendidos'] / $stats['casos_totales']) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departamento de Orientación</title>
    <link rel="icon" href="assets/logo.png">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-body">
    <div class="container">
        
        <!-- La barra de menú o sidebar -->
        <header class="sidebar">
            <form action="" onsubmit="return false;">

                <!-- Perfil de sesión -->
                <div class="title">
                    <div class="logo">
                        <img class="logo" src="assets/logo.png" alt="Logo">
                    </div>
                    <h2>Orientacion</h2>
                </div>

                <!-- Botones de la barra de menú -->
                <div class="button">
                    <div class="action">
                        <!-- Botones modulares -->
                        <div class="divice_action">

                            <a href="index.php?section=inicio" class="action_1 <?php echo ($section === 'inicio') ? 'active' : ''; ?>">
                                <svg class="svg" viewBox="0 0 24 24" fill="" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="" height="" fill=""/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M13.9931 3.43368C12.8564 2.42331 11.1436 2.42331 10.0069 3.43368L2.33565 10.2526C1.92286 10.6195 1.88568 11.2516 2.2526 11.6644C2.61952 12.0771 3.25159 12.1143 3.66437 11.7474L4.00001 11.4491L4.00001 17.0658C3.99996 17.9523 3.99992 18.7161 4.08215 19.3278C4.17028 19.9833 4.36903 20.6117 4.87869 21.1213C5.38835 21.631 6.0167 21.8297 6.67222 21.9179C7.28388 22.0001 8.04769 22 8.93418 22H15.0658C15.9523 22 16.7161 22.0001 17.3278 21.9179C17.9833 21.8297 18.6117 21.631 19.1213 21.1213C19.631 20.6117 19.8297 19.9833 19.9179 19.3278C20.0001 18.7161 20.0001 17.9523 20 17.0659L20 11.4491L20.3356 11.7474C20.7484 12.1143 21.3805 12.0771 21.7474 11.6644C22.1143 11.2516 22.0772 10.6195 21.6644 10.2526L13.9931 3.43368ZM12 16C11.4477 16 11 16.4477 11 17V19C11 19.5523 10.5523 20 10 20C9.44772 20 9 19.5523 9 19V17C9 15.3431 10.3431 14 12 14C13.6569 14 15 15.3431 15 17V19C15 19.5523 14.5523 20 14 20C13.4477 20 13 19.5523 13 19V17C13 16.4477 12.5523 16 12 16Z" fill=""/>
                                </svg>
                                Inicio
                            </a>
                            
                            <a href="index.php?section=estudiantes" class="action_1 <?php echo ($section === 'estudiantes') ? 'active' : ''; ?>">
                                <svg class="svg" viewBox="0 0 24 24" fill="" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="6" r="4" fill=""/>
                                    <path d="M20 17.5C20 19.9853 20 22 12 22C4 22 4 19.9853 4 17.5C4 15.0147 7.58172 13 12 13C16.4183 13 20 15.0147 20 17.5Z" fill=""/>
                                </svg>
                                Estudiantes
                            </a>

                            <a href="index.php?section=usuarios" class="action_1 <?php echo ($section === 'usuarios') ? 'active' : ''; ?>">
                                <svg class="svg" viewBox="0 0 24 24" fill="" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="6" r="4" fill=""/>
                                    <path d="M20 17.5C20 19.9853 20 22 12 22C4 22 4 19.9853 4 17.5C4 15.0147 7.58172 13 12 13C16.4183 13 20 15.0147 20 17.5Z" fill=""/>
                                </svg>
                                Usuarios
                            </a>

                            <a href="index.php?section=T.Condiciones" class="action_1 <?php echo ($section === 'T.Condiciones') ? 'active' : ''; ?>">
                                <svg class="svg" viewBox="0 0 24 24" fill="" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="6" r="4" fill=""/>
                                    <path d="M20 17.5C20 19.9853 20 22 12 22C4 22 4 19.9853 4 17.5C4 15.0147 7.58172 13 12 13C16.4183 13 20 15.0147 20 17.5Z" fill=""/>
                                </svg>
                                T. Condiciones
                            </a>

                            <a href="#" class="action_1">
                                <svg class="svg" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.65517 2.22732C5.2225 2.34037 4.9438 2.50021 4.72718 2.71244C4.42179 3.01165 4.22268 3.43172 4.11382 4.225C4.00176 5.04159 4 6.12387 4 7.67568V16.2442C4.38867 15.9781 4.82674 15.7756 5.29899 15.6517C5.41296 15.6217 5.53103 15.5983 5.65517 15.5799V2.22732Z"/>
                                    <path d="M7.31034 15.5135C7.32206 15.5135 7.33382 15.5135 7.34563 15.5135L20 15.5135V7.67568C20 6.12387 19.9982 5.04159 19.8862 4.22499C19.7773 3.43172 19.5782 3.01165 19.2728 2.71244C18.9674 2.41324 18.5387 2.21816 17.729 2.11151C16.8955 2.00172 15.7908 2 14.2069 2H9.7931C8.79138 2 7.98133 2.00069 7.31034 2.02897V15.5135Z"/>
                                    <path d="M7.47341 17.1351C6.39395 17.1351 6.01657 17.1421 5.72738 17.218C4.93365 17.4264 4.30088 18.0044 4.02952 18.7558C4.0463 19.1382 4.07259 19.4746 4.11382 19.775C4.22268 20.5683 4.42179 20.9884 4.02952 18.7558C4.0463 19.1382 4.07259 19.4746 4.11382 19.775C4.22268 20.5683 4.42179 20.9884 4.53065 19.775C4.62179 19.1088 4.63979 18.2657 4.64329 17.1351H7.47341Z"/>
                                </svg>
                                Bitácora
                            </a>

                            
                            
                            <a href="#" id="btn-list" class="action_1">
                                <svg class="svg" viewBox="0 -4.5 31 31" version="1.1" xmlns="http://www.w3.org/2000/svg">
                                    <g id="Page-1" stroke="none" stroke-width="1" fill-rule="evenodd">
                                        <g id="Icon-Set-Filled" transform="translate(-206.000000, -626.000000)">
                                            <path d="M235,643 L216,643 C214.896,643 214,643.896 214,645 C214,646.104 214.896,647 216,647 L235,647 C236.104,647 237,646.104 237,645 C237,643.896 236.104,643 235,643 L235,643 Z M235,635 L216,635 C214.896,635 214,635.896 214,637 C214,638.104 214.896,639 216,639 L235,639 C236.104,639 237,638.104 237,637 C237,635.896 236.104,635 235,635 L235,635 Z M216,631 L235,631 C236.104,631 237,630.104 237,629 C237,627.896 236.104,627 235,627 L216,627 C214.896,627 214,627.896 214,629 C214,630.104 214.896,631 216,631 L216,631 Z M209,642 C207.343,642 206,643.343 206,645 C206,646.657 207.343,648 209,648 C210.657,648 212,646.657 212,645 C212,643.343 210.657,642 209,642 L209,642 Z M209,634 C207.343,634 206,635.343 206,637 C206,638.657 207.343,640 209,640 C210.657,640 212,638.657 212,637 C212,635.343 210.657,634 209,634 L209,634 Z M209,626 C207.343,626 206,627.343 206,629 C206,630.657 207.343,632 209,632 C210.657,632 212,630.657 212,629 C212,627.343 210.657,626 209,626 L209,626 Z" id="list"></path>
                                        </g>
                                    </g>
                                </svg>
                                <div class="list_action">
                                    lista
                                    <svg class="svg" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10 7L15 12L10 17" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>                                    
                                </div>
                            </a>

                            <!-- Lista para botones modular -->
                            <div id="list-balloon" class="balloon-list hidden">
                                    <ul>
                                        <h3 class="element">lista</h3>
                                        <li>
                                            <a href="" class="action_2">Elemento 1</a>
                                        </li>
                                        <li>
                                            <a href="" class="action_2">Elemento 2</a>
                                        </li>
                                    </ul>
                            </div>

                        </div>
                    </div>

                    <!-- Botón de Salida Vinculado al Cierre de Sesión -->
                    <div class="action exit">
                        <a href="index.php?action=logout" class="action_1">
                            <svg class="svg" viewBox="0 0 24 24" fill="" xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.5" d="M9.052 4.5C9 5.07763 9 5.80355 9 6.72183V17.2781C9 18.1964 9 18.9224 9.05201 19.5H8C5.64298 19.5 4.46447 19.5 3.73223 18.7678C3 18.0355 3 16.857 3 14.5V9.5C3 7.14298 3 5.96447 3.73223 5.23223C4.46447 4.5 5.64298 4.5 8 4.5H9.052Z" fill=""/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.70725 2.4087C9 3.03569 9 4.18259 9 6.4764V17.5236C9 19.8174 9 20.9643 9.70725 21.5913C10.4145 22.2183 11.4955 22.0297 13.6576 21.6526L15.9864 21.2465C18.3809 20.8288 19.5781 20.62 20.2891 19.7417C21 18.8635 21 17.5933 21 15.0529V8.94711C21 6.40671 21 5.13652 20.2891 4.25826C19.5781 3.37999 18.3809 3.17118 15.9864 2.75354L13.6576 2.34736C11.4955 1.97026 10.4145 1.78171 9.70725 2.4087ZM12.75 10.9535C12.75 10.52 12.4142 10.1686 12 10.1686C11.5858 10.1686 11.25 10.52 11.25 10.9535V13.0465C11.25 13.48 11.5858 13.8314 12 13.8314C12.4142 13.8314 12.75 13.48 12.75 13.0465V10.9535Z" fill=""/>
                            </svg>
                            salida
                        </a>
                    </div>

                </div>
            </form>
        </header>

        <div class="container_1">
        
            <div class="barre_menu">
                <div class="rigth">
                    <div class="bread_crumbs">
                        <a href="" class="bread">Inicio / <?php 
                            if ($section === 'estudiantes') {
                                echo 'Estudiantes';
                            } elseif ($section === 'usuarios') {
                                echo 'Usuarios Clínicos';
                            } else {
                                echo ucfirst(htmlspecialchars($datosUsuario['rol']));
                            }
                        ?></a>
                    </div>
                </div>

                <div class="sesion">
                    
                    <div class="table_color">
                        <a href="" class="text_color">
                            <svg class="svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect fill="white"/>
                                <path class="svg1" d="M20.6693 13.6587C21.0118 13.3164 21.5888 13.3361 21.7758 13.7828C21.9201 14.1275 21.9999 14.506 21.9999 14.9032L21.9999 17.7009C21.9999 18.2913 21.9999 18.8006 21.9618 19.2184C21.9215 19.6603 21.8322 20.0977 21.5926 20.5093C21.3313 20.9581 20.958 21.3315 20.5091 21.5928C20.0975 21.8324 19.6601 21.9217 19.2182 21.962C18.8004 22.0001 18.2912 22.0001 17.7008 22L13.2901 22C12.9613 22 12.7783 21.5497 13.0108 21.3172V21.3172L20.6693 13.6587V13.6587Z"/>
                                <path class="svg2" d="M12.9566 5C12.9202 4.52184 13.0645 4.03078 13.4322 3.72288C13.5123 3.65578 13.5911 3.59249 13.6686 3.53335C14.1944 3.13215 14.7793 2.82837 15.5 2.82837C16.2208 2.82837 16.8057 3.13215 17.3315 3.53335C17.8222 3.9077 18.3622 4.44783 18.989 5.0747L19.9253 6.01095C20.5522 6.63776 21.0923 7.17783 21.4666 7.66849C21.8678 8.19433 22.1716 8.77917 22.1716 9.49994C22.1716 10.2207 21.8678 10.8056 21.4666 11.3314C21.0923 11.8221 20.5522 12.3621 19.9253 12.9889L13.5924 19.3218C13.3681 19.5461 12.9325 19.3163 12.9566 19V19C13.0003 18.4251 13.0003 17.7792 13.0002 17.1187L13.0002 13.7028C13.0001 11.4465 13.0001 9.19036 13.0002 6.93416L13.0002 6.88118C13.0003 6.22073 13.0003 5.5749 12.9566 5V5Z"/>
                                <path class="svg3" fill-rule="evenodd" clip-rule="evenodd" d="M12 6.93418C11.9998 10.3114 12 13.6886 12 17.0658C12.0001 17.9523 12.0001 18.7161 11.9179 19.3278C11.8297 19.9833 11.631 20.6117 11.1213 21.1213C10.6117 21.631 9.98331 21.8297 9.32779 21.9179C8.55882 22.0213 7.77397 22 7 22C6.22604 22 5.44119 22.0213 4.67221 21.9179C4.0167 21.8297 3.38835 21.631 2.87868 21.1213C2.36902 20.6117 2.17028 19.9833 2.08214 19.3278C1.99991 18.7161 1.99995 17.9523 2 17.0658L2 6.93418C1.99995 6.04769 1.99991 5.28388 2.08215 4.67222C2.17028 4.0167 2.36902 3.38835 2.87868 2.87869C3.38835 2.36903 4.0167 2.17028 4.67221 2.08215C5.29896 1.99789 6.08545 2.00001 7 2.00001C7.77129 2.00001 8.56234 1.97924 9.3277 2.08215C9.98331 2.17028 10.6117 2.36903 11.1213 2.87869C11.631 3.38835 11.8297 4.0167 11.9179 4.67222C12.0001 5.28388 12.0001 6.04769 12 6.93418ZM7.00001 18.01C6.44772 18.01 6.00001 17.5623 6.00001 17.01L6.00001 17C6.00001 16.4477 6.44772 16 7.00001 16C7.55229 16 8.00001 16.4477 8.00001 17L8.00001 17.01C8.00001 17.5623 7.55229 18.01 7.00001 18.01Z"/>
                            </svg>
                        </a>
                    </div>

                    <!-- Datos dinámicos del perfil del usuario en la sesión -->
                    <div class="user user_menu">
                        <button class="user_trigger" onclick="toggleMenu()">
                            <div class="user-info">
                                <span class="name_user"><?php echo htmlspecialchars($datosUsuario['nombre_completo']); ?></span>
                                <h4><?php echo ucfirst(htmlspecialchars($datosUsuario['rol'])); ?></h4>
                            </div>
                            <div class="imag_user">
                                <img class="imag_user" src="assets/user-icon.webp" alt="Usuario">
                            </div>
                        </button>
                        
                        <div id="dropdown" class="dropdown-menu">
                            <div class="menu-header"><?php echo ucfirst(htmlspecialchars($datosUsuario['rol'])); ?></div> 
                            <a href="#">Configuración</a>
                            <a href="#">Editar</a>
                            <hr>
                            <a href="index.php?action=logout" class="salir">Salir</a>
                        </div>
                    </div>

                </div>

            </div>
            
            <main class="main">
                <!-- Se añade dinámicamente una clase basada en la sección activa -->
                <div class="main_pag section-<?php echo htmlspecialchars($section); ?>">

                    <!-- Cabecera Dinámica del Panel -->
                    <div class="grafic_main">
                        <div class="grafic_ti">
                            <div class="content_grafic_title">         
                                <h4 class="grafic_title">
                                    <?php 
                                        if ($section === 'estudiantes') {
                                            echo 'Gestión de Estudiantes';
                                        } elseif ($section === 'usuarios') {
                                            echo 'Gestión de Usuarios Clínicos';
                                        } else {
                                            echo 'Panel de Control - Orientación';
                                        }
                                    ?>
                                </h4>
                                <h5 class="grafic_title_1">
                                    <?php 
                                        if ($section === 'estudiantes') {
                                            echo 'Registro y listado de alumnos neurodivergentes bajo acompañamiento.';
                                        } elseif ($section === 'usuarios') {
                                            echo 'Control de accesos, roles y habilitación del personal del departamento.';
                                        } else {
                                            echo 'Hola ' . htmlspecialchars($datosUsuario['nombre_completo']) . ', aquí tienes los datos actualizados de tu jornada de trabajo.';
                                        }
                                    ?>
                                </h5>
                            </div>
                            <button class="report">Reporte PDF</button>
                        </div>
                    </div>

                    <!-- Alertas flotantes directas para las operaciones -->
                    <?php if (!empty($mensaje_registro)): ?>
                        <div style="background-color: #d1fae5; border-left: 4px solid #10b981; color: #065f46; padding: 15px; margin: 15px 0; border-radius: 6px; width: 100%; box-sizing: border-box;">
                            <strong>Éxito:</strong> <?php echo htmlspecialchars($mensaje_registro); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error_registro)): ?>
                        <div style="background-color: #fee2e2; border-left: 4px solid #ef4444; color: #991b1b; padding: 15px; margin: 15px 0; border-radius: 6px; width: 100%; box-sizing: border-box;">
                            <strong>Error:</strong> <?php echo htmlspecialchars($error_registro); ?>
                        </div>
                    <?php endif; ?>

                    <!-- RENDERS DINAMICOS SEGUN LA SECCION SELECCIONADA -->
                    <?php if ($section === 'inicio'): ?>
                        <!-- Indicadores del Dashboard Dinámicos -->
                        <div class="grafic">
                            <h4 class="grafic_nom">Especialistas Activos</h4>
                            <span class="calc"><?php echo htmlspecialchars($stats['especialistas_activos']); ?>
                                <div class="cubo_calc">                                       
                                    <div class="pie-chart" style="--porcentaje: <?php echo $pct_especialistas; ?>%;"></div>
                                    <span class="calc_total"><?php echo htmlspecialchars($stats['especialistas_activos']); ?>/<?php echo htmlspecialchars($stats['especialistas_totales']); ?></span>
                                </div>
                            </span>
                        </div>
                        
                        <div class="grafic">
                            <h4 class="grafic_nom">Estudiantes Neurodivergentes</h4>
                            <span class="calc"><?php echo htmlspecialchars($stats['estudiantes_nd_activos']); ?>
                                <div class="cubo_calc">
                                    <div class="pie-chart" style="--porcentaje: <?php echo $pct_estudiantes; ?>%;"></div>
                                    <span class="calc_total"><?php echo htmlspecialchars($stats['estudiantes_nd_activos']); ?>/<?php echo htmlspecialchars($stats['estudiantes_nd_totales']); ?></span>
                                </div>
                            </span>
                        </div>
                        
                        <div class="grafic">
                            <h4 class="grafic_nom">Atenciones Realizadas</h4>
                            <span class="calc"><?php echo htmlspecialchars($stats['sesiones_realizadas']); ?>
                                <div class="cubo_calc">
                                    <div class="pie-chart" style="--porcentaje: <?php echo $pct_sesiones; ?>%;"></div>
                                    <span class="calc_total"><?php echo htmlspecialchars($stats['sesiones_realizadas']); ?>/<?php echo htmlspecialchars($stats['sesiones_totales']); ?></span>
                                </div>
                            </span>
                        </div>
                        
                        <div class="grafic">
                            <h4 class="grafic_nom">Casos Activos Generales</h4>
                            <span class="calc"><?php echo htmlspecialchars($stats['casos_atendidos']); ?>
                                <div class="cubo_calc">
                                    <div class="pie-chart" style="--porcentaje: <?php echo $pct_casos; ?>%;"></div>
                                    <span class="calc_total"><?php echo htmlspecialchars($stats['casos_atendidos']); ?>/<?php echo htmlspecialchars($stats['casos_totales']); ?></span>
                                </div>
                            </span>
                        </div>

                        <!-- Contenedores para tus gráficos dinámicos con Chart.js -->
                        <div class="tipografic">
                            <canvas id="myChart"></canvas>  
                        </div>

                        <div class="tipografic">
                            <div class="controles-grafica">
                                <button onclick="actualizarEscala('año')">Año</button>
                                <button onclick="actualizarEscala('año_completo')">Meses</button>
                                <button onclick="actualizarEscala('mes')">Mes</button>
                                <button onclick="actualizarEscala('semana')">Semana</button>
                            </div>
                            <div style="height: 90%; width: 90%; margin: auto;">
                                <canvas id="chartTiempo"></canvas>
                            </div>
                        </div>

                    <?php elseif ($section === 'estudiantes'): ?>
                        <div class="module-layout">
                            
                            <!-- Tarjeta de Registro de Estudiantes -->
                            <div class="form-card">
                                <h3 class="module-title">
                                    <?php echo $edit_mode ? 'Editar Alumno' : 'Registrar Nuevo Alumno'; ?>
                                </h3>
                                <form action="index.php?section=estudiantes" method="POST" autocomplete="off" style="display: flex; flex-direction: column; gap: 15px;">
                                    <input type="hidden" name="action_estudiante" value="<?php echo $edit_mode ? 'actualizar' : 'registrar'; ?>">
                                    <?php if ($edit_mode): ?>
                                        <input type="hidden" name="id_estudiante" value="<?php echo (int)$estudiante_editar['id']; ?>">
                                    <?php endif; ?>
                                    
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label for="nombre_estudiante" class="form-label">Nombre Completo:</label>
                                        <input type="text" id="nombre_estudiante" name="nombre_estudiante" class="form-input" placeholder="Nombre y Apellido" required style="width: 100%; box-sizing: border-box;" value="<?php echo $edit_mode ? htmlspecialchars($estudiante_editar['nombre']) : ''; ?>">
                                    </div>
                                    
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label for="tipo_neurodivergencia" class="form-label">Diagnóstico Principal:</label>
                                        <select id="tipo_neurodivergencia" name="tipo_neurodivergencia" class="form-input" required style="width: 100%; box-sizing: border-box; background-color: #fff; height: 38px;">
                                            <option value="">-- Seleccionar Diagnóstico --</option>
                                            <option value="TEA" <?php echo ($edit_mode && $estudiante_editar['tipo_neurodivergencia'] === 'TEA') ? 'selected' : ''; ?>>TEA (Autismo)</option>
                                            <option value="TDAH" <?php echo ($edit_mode && $estudiante_editar['tipo_neurodivergencia'] === 'TDAH') ? 'selected' : ''; ?>>TDAH</option>
                                            <option value="Dislexia" <?php echo ($edit_mode && $estudiante_editar['tipo_neurodivergencia'] === 'Dislexia') ? 'selected' : ''; ?>>Dislexia</option>
                                            <option value="Asperger" <?php echo ($edit_mode && $estudiante_editar['tipo_neurodivergencia'] === 'Asperger') ? 'selected' : ''; ?>>Asperger</option>
                                            <option value="TOC" <?php echo ($edit_mode && $estudiante_editar['tipo_neurodivergencia'] === 'TOC') ? 'selected' : ''; ?>>TOC</option>
                                            <option value="Otro" <?php echo ($edit_mode && $estudiante_editar['tipo_neurodivergencia'] === 'Otro') ? 'selected' : ''; ?>>Otro Diagnóstico</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label for="edad_estudiante" class="form-label">Edad del Alumno:</label>
                                        <input type="number" id="edad_estudiante" name="edad_estudiante" class="form-input" min="3" max="25" placeholder="Edad en años" required style="width: 100%; box-sizing: border-box;" value="<?php echo $edit_mode ? (int)$estudiante_editar['edad'] : ''; ?>">
                                    </div>
                                    
                                    <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-bottom: 0; padding-top: 5px;">
                                        <input type="checkbox" id="activo_estudiante" name="activo_estudiante" style="width: 18px; height: 18px; cursor: pointer;" <?php echo (!$edit_mode || (isset($estudiante_editar['activo']) && $estudiante_editar['activo'] == 1)) ? 'checked' : ''; ?>>
                                        <label for="activo_estudiante" class="form-label" style="cursor: pointer; margin-bottom: 0;">Acompañamiento Activo</label>
                                    </div>
                                    
                                    <div class="form-actions">
                                        <button type="submit" class="btn-submit">
                                            <?php echo $edit_mode ? 'Guardar Cambios' : 'Registrar Alumno'; ?>
                                        </button>
                                        <?php if ($edit_mode): ?>
                                            <a href="index.php?section=estudiantes" class="btn-action btn-cancel" style="width: 100%; text-align: center; box-sizing: border-box;">Cancelar Edición</a>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>

                            <!-- Tarjeta de Listado de Estudiantes -->
                            <div class="table-card">
                                <h3 class="module-title">Alumnos Bajo Seguimiento Clínico</h3>
                                <?php if (empty($estudiantesList)): ?>
                                    <p style="color: #666666; font-style: italic; text-align: center; margin-top: 30px;">No se encuentran alumnos registrados actualmente.</p>
                                <?php else: ?>
                                    <table class="estudiantes-table">
                                        <thead>
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Diagnóstico</th>
                                                <th>Edad</th>
                                                <th>Estado</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($estudiantesList as $estudiante): ?>
                                                <?php 
                                                    $diag = strtolower($estudiante['tipo_neurodivergencia']);
                                                    $badgeClass = 'badge-otro';
                                                    if (in_array($diag, ['tea', 'tdah', 'dislexia', 'asperger', 'toc'])) {
                                                        $badgeClass = 'badge-' . $diag;
                                                    }
                                                ?>
                                                <tr>
                                                    <td><strong><?php echo htmlspecialchars($estudiante['nombre']); ?></strong></td>
                                                    <td>
                                                        <span class="badge <?php echo $badgeClass; ?>">
                                                            <?php echo htmlspecialchars($estudiante['tipo_neurodivergencia']); ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo (int)$estudiante['edad']; ?> años</td>
                                                    <td>
                                                        <?php if ($estudiante['activo'] == 1): ?>
                                                            <span class="status-active">● Activo</span>
                                                        <?php else: ?>
                                                            <span class="status-inactive">○ Pausado</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div class="action-links">
                                                            <a href="index.php?section=estudiantes&edit_id=<?php echo (int)$estudiante['id']; ?>" class="btn-action btn-edit">Editar</a>
                                                            <a href="index.php?section=estudiantes&delete_id=<?php echo (int)$estudiante['id']; ?>" class="btn-action btn-delete" onclick="return confirm('¿Está seguro de que desea eliminar a este estudiante de los registros? Esta acción no se puede deshacer.');">Eliminar</a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>
                            </div>

                        </div>

                    <?php elseif ($section === 'usuarios'): ?>
                        <div class="module-layout">
                            
                            <!-- Tarjeta Izquierda: Formulario de Usuario -->
                            <div class="form-card">
                                <h3 class="module-title">
                                    <?php echo $edit_user_mode ? 'Editar Usuario' : 'Registrar Nuevo Usuario'; ?>
                                </h3>
                                <form action="index.php?section=usuarios&tab=<?php echo htmlspecialchars($user_tab); ?>" method="POST" autocomplete="off" style="display: flex; flex-direction: column; gap: 15px;">
                                    <input type="hidden" name="action_usuario" value="<?php echo $edit_user_mode ? 'actualizar' : 'registrar'; ?>">
                                    <?php if ($edit_user_mode): ?>
                                        <input type="hidden" name="id_usuario" value="<?php echo (int)$usuario_editar['id']; ?>">
                                    <?php endif; ?>
                                    
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label for="usuario_username" class="form-label">Nombre de Usuario (Login):</label>
                                        <input type="text" id="usuario_username" name="usuario_username" class="form-input" placeholder="Ej: marcos_orientador" required style="width: 100%; box-sizing: border-box;" value="<?php echo $edit_user_mode ? htmlspecialchars($usuario_editar['usuario']) : ''; ?>">
                                    </div>

                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label for="usuario_nombre_completo" class="form-label">Nombre Completo:</label>
                                        <input type="text" id="usuario_nombre_completo" name="usuario_nombre_completo" class="form-input" placeholder="Ej: Lic. Marcos Pérez" required style="width: 100%; box-sizing: border-box;" value="<?php echo $edit_user_mode ? htmlspecialchars($usuario_editar['nombre_completo']) : ''; ?>">
                                    </div>

                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label for="usuario_correo" class="form-label">Correo Electrónico:</label>
                                        <input type="email" id="usuario_correo" name="usuario_correo" class="form-input" placeholder="Ej: marcos@orientacion.com" required style="width: 100%; box-sizing: border-box;" value="<?php echo $edit_user_mode ? htmlspecialchars($usuario_editar['correo']) : ''; ?>">
                                    </div>
                                    
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label for="usuario_rol" class="form-label">Rol en el Departamento:</label>
                                        <select id="usuario_rol" name="usuario_rol" class="form-input" required style="width: 100%; box-sizing: border-box; background-color: #fff; height: 38px;">
                                            <option value="">-- Seleccionar Rol --</option>
                                            <option value="coordinador" <?php echo ($edit_user_mode && $usuario_editar['rol'] === 'coordinador') ? 'selected' : ''; ?>>Coordinador (Nivel 3)</option>
                                            <option value="especialista" <?php echo ($edit_user_mode && $usuario_editar['rol'] === 'especialista') ? 'selected' : ''; ?>>Especialista (Nivel 2)</option>
                                            <option value="orientador" <?php echo ($edit_user_mode && $usuario_editar['rol'] === 'orientador') ? 'selected' : ''; ?>>Orientador (Nivel 1)</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label for="usuario_edad" class="form-label">Edad:</label>
                                        <input type="number" id="usuario_edad" name="usuario_edad" class="form-input" min="18" max="99" placeholder="Edad" required style="width: 100%; box-sizing: border-box;" value="<?php echo $edit_user_mode ? (int)$usuario_editar['edad'] : ''; ?>">
                                    </div>

                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label for="usuario_clave" class="form-label">Contraseña:</label>
                                        <input type="password" id="usuario_clave" name="usuario_clave" class="form-input" style="width: 100%; box-sizing: border-box;" placeholder="<?php echo $edit_user_mode ? 'Dejar en blanco para no cambiar' : 'Escribe la contraseña'; ?>" <?php echo $edit_user_mode ? '' : 'required'; ?>>
                                    </div>
                                    
                                    <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-bottom: 0; padding-top: 5px;">
                                        <input type="checkbox" id="usuario_activo" name="usuario_activo" style="width: 18px; height: 18px; cursor: pointer;" <?php echo (!$edit_user_mode || (isset($usuario_editar['activo']) && $usuario_editar['activo'] == 1)) ? 'checked' : ''; ?>>
                                        <label for="usuario_activo" class="form-label" style="cursor: pointer; margin-bottom: 0;">Cuenta Habilitada</label>
                                    </div>
                                    
                                    <div class="form-actions">
                                        <button type="submit" class="btn-submit">
                                            <?php echo $edit_user_mode ? 'Guardar Cambios' : 'Registrar Usuario'; ?>
                                        </button>
                                        <?php if ($edit_user_mode): ?>
                                            <a href="index.php?section=usuarios&tab=<?php echo htmlspecialchars($user_tab); ?>" class="btn-action btn-cancel" style="width: 100%; text-align: center; box-sizing: border-box;">Cancelar Edición</a>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>

                            <!-- Tarjeta Derecha: tabla doble(Habilitados, Inhabilitados) -->
                            <div class="table-card">
                                <!-- Carpeta de Pestañas -->
                                <div class="folder-tabs">
                                    <a href="index.php?section=usuarios&tab=habilitados" class="tab-button <?php echo ($user_tab === 'habilitados') ? 'active-tab' : ''; ?>">
                                        Personal Habilitado (<?php echo count($usuariosHabilitados); ?>)
                                    </a>
                                    <a href="index.php?section=usuarios&tab=inhabilitados" class="tab-button <?php echo ($user_tab === 'inhabilitados') ? 'active-tab' : ''; ?>">
                                        Historial Inactivos (<?php echo count($usuariosInhabilitados); ?>)
                                    </a>
                                </div>

                                <h3 class="module-title" style="margin-top: 10px;">
                                    <?php echo ($user_tab === 'habilitados') ? 'Especialistas Clínicos en Servicio' : 'Historial de Cuentas Inhabilitadas'; ?>
                                </h3>

                                <?php 
                                    $listaRenderizar = ($user_tab === 'habilitados') ? $usuariosHabilitados : $usuariosInhabilitados; 
                                ?>

                                <?php if (empty($listaRenderizar)): ?>
                                    <p style="color: #666666; font-style: italic; text-align: center; margin-top: 30px;">
                                        No hay usuarios registrados en esta categoría.
                                    </p>
                                <?php else: ?>
                                    <table class="estudiantes-table">
                                        <thead>
                                            <tr>
                                                <th>Usuario</th>
                                                <th>Nombre</th>
                                                <th>Rol</th>
                                                <th>Correo</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($listaRenderizar as $userItem): ?>
                                                <tr>
                                                    <td><strong>@<?php echo htmlspecialchars($userItem['usuario']); ?></strong></td>
                                                    <td><?php echo htmlspecialchars($userItem['nombre_completo']); ?></td>
                                                    <td>
                                                        <span class="badge-rol badge-<?php echo htmlspecialchars($userItem['rol']); ?>">
                                                            <?php echo htmlspecialchars($userItem['rol']); ?>
                                                        </span>
                                                    </td>
                                                    <td><small><?php echo htmlspecialchars($userItem['correo']); ?></small></td>
                                                    <td>
                                                        <div class="action-links">
                                                            <a href="index.php?section=usuarios&tab=<?php echo htmlspecialchars($user_tab); ?>&edit_user_id=<?php echo (int)$userItem['id']; ?>" class="btn-action btn-edit">Editar</a>
                                                            
                                                            <?php if (!isset($userItem['activo']) || $userItem['activo'] == 1): ?>
                                                                <!-- Botón Deshabilitar (Estilo Rojo) -->
                                                                <a href="index.php?section=usuarios&tab=habilitados&disable_id=<?php echo (int)$userItem['id']; ?>" class="btn-action btn-delete" onclick="return confirm('¿Está seguro de que desea deshabilitar a este especialista clínico? Su cuenta perderá acceso al sistema temporalmente.');">Deshabilitar</a>
                                                            <?php else: ?>
                                                                <!-- Botón Habilitar (Estilo Verde) -->
                                                                <a href="index.php?section=usuarios&tab=inhabilitados&enable_id=<?php echo (int)$userItem['id']; ?>" class="btn-action btn-success">Habilitar</a>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php endif; ?>
                            </div>

                        </div>
                    <?php endif; ?>

                </div>
            </main>

        </div>

    </div>

</body>

<!-- puente de datos: Inyectar variables de PHP para que Chart.js las lea en vivo -->
<script>
    window.datosSistemaReal = {
        especialistas: <?php echo (int)$stats['especialistas_activos']; ?>,
        estudiantes: <?php echo (int)$stats['estudiantes_nd_activos']; ?>,
        sesiones: <?php echo (int)$stats['sesiones_realizadas']; ?>,
        casos: <?php echo (int)$stats['casos_atendidos']; ?>
    };
</script>

<!-- Recursos y librerías del sistema de gestión -->
<script src="js/recuse.js"></script>
<script src="js/main.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>  
</html>