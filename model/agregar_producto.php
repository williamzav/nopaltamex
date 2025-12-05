<?php
// Decodificar los datos JSON enviados desde el cliente
$producto = json_decode($_POST['producto'], true);

require_once 'conector.model.php';
Conector::abrir_conexion();
$conexion = Conector::obtener_conexion();

try {
    // Asignar los valores decodificados a variables
    $tamano = $producto[0];
    $precio = $producto[1];
    $cajas = $producto[2];
    $unidadesxcaja = $producto[3];
    $unidadestotales = $producto[4];
    $preciototal = $producto[5];

    // nos ayuda a insertar un nuevo registro
    $insercion = $conexion->prepare("
        INSERT INTO t_nopaltamex 
        (Tamaño, Precio, Cajas, UnidadesxCaja, UnidadesTotales, PrecioTotal) 
        VALUES (:tamano, :precio, :cajas, :unidadesxcaja, :unidadestotales, :preciototal)
    ");

    // nos ayuda a vincular los valores
    $insercion->bindParam(':tamano', $tamano);
    $insercion->bindParam(':precio', $precio);
    $insercion->bindParam(':cajas', $cajas);
    $insercion->bindParam(':unidadesxcaja', $unidadesxcaja);
    $insercion->bindParam(':unidadestotales', $unidadestotales);
    $insercion->bindParam(':preciototal', $preciototal);

    // Ejecutar la consulta
    $insercion->execute();

    // Si la inserción es exitosa, devolver una respuesta JSON con un estado de éxito y los datos insertados
    echo json_encode(["status" => "success", "data" => $producto]);

} catch (PDOException $e) {
    // Si ocurre un error, devolver una respuesta JSON con un estado de error y el mensaje de error
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>