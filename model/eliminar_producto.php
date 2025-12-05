<?php
require_once 'conector.model.php';
Conector::abrir_conexion();
$conexion = Conector::obtener_conexion();

try {
    $id = $_GET['id'];
    $eliminar = $conexion->prepare("DELETE FROM t_nopaltamex WHERE id_nopaltamex = :id_nopaltamex");
    $eliminar -> bindParam(':id_nopaltamex',$id);
    if ($eliminar->execute()) {
        echo json_encode([1,"Eliminacion exitosa"]);
    }else{
        echo json_encode([0,"Error al eliminar datos"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}

?>