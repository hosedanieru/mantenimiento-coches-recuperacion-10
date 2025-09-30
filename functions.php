<?php
function obtenerServicios($conexion) {
    $sql = "SELECT servicios.*, vehiculos.placa, vehiculos.marca, vehiculos.modelo
            FROM servicios
            LEFT JOIN vehiculos ON servicios.vehiculo_id = vehiculos.id
            ORDER BY fecha DESC";
    return $conexion->query($sql);
}
?>
