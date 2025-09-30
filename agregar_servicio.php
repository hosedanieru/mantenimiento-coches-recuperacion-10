<?php
include 'config.php';
$vehiculos = $conexion->query("SELECT * FROM vehiculos");

if ($_POST) {
    $conexion->query("INSERT INTO servicios(vehiculo_id,tipo_servicio,descripcion,costo,kilometraje,fecha) 
    VALUES ('{$_POST['vehiculo_id']}','{$_POST['tipo_servicio']}','{$_POST['descripcion']}','{$_POST['costo']}','{$_POST['kilometraje']}','{$_POST['fecha']}')");
    header("Location: index.php");
}
?>
<form method="post">
    Vehículo:
    <select name="vehiculo_id">
        <?php while($v = $vehiculos->fetch_assoc()) { echo "<option value='{$v['id']}'>{$v['placa']} - {$v['marca']} {$v['modelo']}</option>"; } ?>
    </select><br>
    Tipo de servicio: <input type="text" name="tipo_servicio" required><br>
    Descripción: <textarea name="descripcion"></textarea><br>
    Costo: <input type="number" step="0.01" name="costo"><br>
    Kilometraje: <input type="number" name="kilometraje"><br>
    Fecha: <input type="date" name="fecha"><br>
    <button type="submit">Guardar</button>
</form>
