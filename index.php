<?php
include 'config.php';
include 'functions.php';
$servicios = obtenerServicios($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mantenimiento de Vehículos</title>
</head>
<body>
    <h1>Historial de Mantenimiento</h1>
    <a href="agregar_vehiculo.php">➕ Registrar Vehículo</a> |
    <a href="agregar_servicio.php">🛠 Registrar Servicio</a> |
    <a href="exportar_pdf.php">📄 Exportar PDF</a> |
    <a href="grafico.php">📊 Ver Gráfico</a>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th><th>Placa</th><th>Vehículo</th><th>Servicio</th>
            <th>Costo</th><th>Kilometraje</th><th>Fecha</th>
        </tr>
        <?php while($row = $servicios->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['placa'] ?></td>
            <td><?= $row['marca'].' '.$row['modelo'] ?></td>
            <td><?= $row['tipo_servicio'] ?></td>
            <td>$<?= $row['costo'] ?></td>
            <td><?= $row['kilometraje'] ?> km</td>
            <td><?= $row['fecha'] ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
