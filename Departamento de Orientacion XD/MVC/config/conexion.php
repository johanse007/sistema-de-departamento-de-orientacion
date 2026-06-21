<?php
class Conexion {
    public static function conectar() {
        $db_host = "localhost";
        $db_user = "root";
        $db_pass = "";
        $db_name = "departamento_orientacion"; 

        try {
            $conexion = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexion;
        } catch (PDOException $e) {
            die("Error crítico de conexión: " . $e->getMessage());
        }
    }
}
?>