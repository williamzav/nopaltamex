<?php

require_once 'conector.model.php';
Conector::abrir_conexion();
$conexion = Conector::obtener_conexion();

try {
    $id = $_GET['id'];
    $consulta = $conexion->prepare("SELECT * FROM t_nopaltamex WHERE id_nopaltamex = :id_nopaltamex");
    $consulta -> bindParam(':id_nopaltamex',$id);
    $consulta->execute();
    $datos = $consulta->fetch(PDO::FETCH_ASSOC);
    if (count($datos) > 0){
        echo json_encode([1,$datos]);
    }else{
        echo json_encode([0,"Sin datos"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}

?>