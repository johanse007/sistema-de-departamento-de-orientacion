<?php
require_once 'config/conexion.php';

class UsuarioModel {
    private $db;

    public function __construct() {
        $this->db = Conexion::conectar();
    }

    public function obtenerUsuario($nombreUsuario) {
        $stmt = $this->db->prepare("SELECT id, usuario, clave, nombre_completo, correo, rol, edad FROM usuarios WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $nombreUsuario, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerUsuarioPorEmail($correo) {
        $stmt = $this->db->prepare("SELECT id, usuario, nombre_completo, correo FROM usuarios WHERE correo = :correo");
        $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function guardarTokenRecuperacion($id, $token, $expiracion) {
        $stmt = $this->db->prepare("UPDATE usuarios SET token_recuperacion = :token, expiracion_token = :expiracion WHERE id = :id");
        $stmt->bindParam(':token', $token, PDO::PARAM_STR);
        $stmt->bindParam(':expiracion', $expiracion, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function obtenerUsuarioPorToken($token) {
        $stmt = $this->db->prepare("SELECT id, usuario FROM usuarios WHERE token_recuperacion = :token AND expiracion_token > NOW()");
        $stmt->bindParam(':token', $token, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarClave($id, $clave_encriptada) {
        $stmt = $this->db->prepare("UPDATE usuarios SET clave = :clave, token_recuperacion = NULL, expiracion_token = NULL WHERE id = :id");
        $stmt->bindParam(':clave', $clave_encriptada, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

?>