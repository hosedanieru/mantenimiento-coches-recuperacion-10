<?php
include 'config.php';

$sql = "SELECT MONTH(fecha) as mes, SUM(costo) as total, AVG(kilometraje) as km 
        FROM servicios GROUP BY MONTH(fecha)";
$result = $conexion->query($sql);

$meses = [];
$costos = [];
$kms = [];

while($row = $result->fetch_assoc()){
    $meses[] = $row['mes'];
    $costos[] = $row['total'];
    $kms[] = $row['km'];
}
?>
<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<h2>Costo de Mantenimiento por Mes</h2>
<canvas id="grafico"></canvas>
<script>
const ctx = document.getElementById('grafico').getContext('2d');
const grafico = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($meses) ?>,
        datasets: [
            {
                label: 'Costo total ($)',
                data: <?= json_encode($costos) ?>,
                backgroundColor: '#ff5722'
            },
            {
                label: 'Promedio Kilometraje',
                data: <?= json_encode($kms) ?>,
                backgroundColor: '#4caf50'
            }
        ]
    }
});
</script>
</body>
</html>
