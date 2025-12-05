<?php
$datos = json_decode($_POST['datos'], true);
require_once 'conector.model.php';
Conector::abrir_conexion();
$conexion = Conector::obtener_conexion();

try {
    $consulta = $_POST['datos'];
    $consulta = $conexion->prepare("SELECT * FROM t_usuarios WHERE usuario = :usuario");
    $consulta->bindParam(':usuario', $datos[2]);
    $consulta->execute();
    $consulta = $consulta->fetch(PDO::FETCH_ASSOC);
    if (!$consulta) {

        $insercion = $conexion->prepare("
        INSERT INTO t_usuarios (Nombre, Apellido, Usuario, Correo, Password) VALUES 
        (:nombre, :apellido, :usuario, :email, :pass)");

        $insercion->bindParam(':nombre', $datos[0]);
        $insercion->bindParam(':apellido', $datos[1]);
        $insercion->bindParam(':usuario', $datos[2]);
        $insercion->bindParam(':email', $datos[3]);
        $pass = password_hash($datos[4], PASSWORD_BCRYPT);
        $insercion->bindParam(':pass', $pass);
        
        if ($insercion->execute()) {
            echo json_encode(["status" => "success", "message" => "Registro correcto", "redirect" => "login"]);
        }else{
            echo json_encode(["status" => "error", "message" => "Registro Fallido", "redirect" => "registro"]);
        }
    }else{
        echo json_encode(["status" => "success", "message" => "Usuario ya registrado", "redirect" => "registro"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
