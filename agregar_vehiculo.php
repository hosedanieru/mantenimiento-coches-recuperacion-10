<?php
include 'config.php';
if ($_POST) {
    $conexion->query("INSERT INTO vehiculos(placa,marca,modelo,anio) 
    VALUES ('{$_POST['placa']}','{$_POST['marca']}','{$_POST['modelo']}','{$_POST['anio']}')");
    header("Location: index.php");
}
?>
<form method="post">
    Placa: <input type="text" name="placa" required><br>
    Marca: <input type="text" name="marca"><br>
    Modelo: <input type="text" name="modelo"><br>
    Año: <input type="number" name="anio"><br>
    <button type="submit">Guardar</button>
</form>
