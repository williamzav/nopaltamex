<?php
require_once 'conector.model.php';
Conector::abrir_conexion();
$conexion = Conector::obtener_conexion();
$producto = $_POST['datos'];
try {
    $id_nopaltamex = $producto[0];
    $tamano = $producto[1];
    $precio = $producto[2];
    $cajas = $producto[3];
    $unidadesxcaja = $producto[4];
    $unidadestotales = $producto[5];
    $preciototal = $producto[6];
    $actualizar = $conexion->prepare("
    UPDATE t_nopaltamex SET Tamaño = :tamano, Precio = :precio, Cajas = :cajas, UnidadesxCaja = :unidadesxcaja, UnidadesTotales = :unidadestotales, PrecioTotal = :preciototal WHERE id_nopaltamex = :id_nopaltamex
    ");
    $actualizar->bindParam(':id_nopaltamex', $id_nopaltamex);
    $actualizar->bindParam(':tamano', $tamano);
    $actualizar->bindParam(':precio', $precio);
    $actualizar->bindParam(':cajas', $cajas);
    $actualizar->bindParam(':unidadesxcaja', $unidadesxcaja);
    $actualizar->bindParam(':unidadestotales', $unidadestotales);
    $actualizar->bindParam(':preciototal', $preciototal);
    if($actualizar->execute()){
        echo json_encode([1, "Actualizacion correcta"]);
    }else{
        echo json_encode([0, "Actualizacion fallida"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>