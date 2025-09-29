<?php
require_once 'functions.php';

$movs = fetchAll("SELECT * FROM movimientos ORDER BY fecha DESC");

// Totales
$total_ingresos = fetchAll("SELECT SUM(monto) as total FROM movimientos WHERE tipo='ingreso'")[0]['total'] ?? 0;
$total_gastos = fetchAll("SELECT SUM(monto) as total FROM movimientos WHERE tipo='gasto'")[0]['total'] ?? 0;
$balance = $total_ingresos - $total_gastos;
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Control de gastos</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <h1>Control de gastos personales</h1>
  <a href="movimientos_add.php">Registrar movimiento</a> |
  <a href="balance_pdf.php">Descargar Balance PDF</a>
  
  <h2>Resumen</h2>
  <p>Ingresos: <b><?= number_format($total_ingresos,2) ?></b></p>
  <p>Gastos: <b><?= number_format($total_gastos,2) ?></b></p>
  <p>Balance: <b><?= number_format($balance,2) ?></b></p>
  
  <h2>Movimientos</h2>
  <table border="1" cellpadding="6">
    <tr><th>Fecha</th><th>Tipo</th><th>Descripción</th><th>Monto</th></tr>
    <?php foreach($movs as $m): ?>
      <tr>
        <td><?= $m['fecha'] ?></td>
        <td><?= ucfirst($m['tipo']) ?></td>
        <td><?= htmlspecialchars($m['descripcion']) ?></td>
        <td><?= number_format($m['monto'],2) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  
  <h2>Gráfico</h2>
  <canvas id="chart" width="400" height="200"></canvas>
  <script>
    new Chart(document.getElementById('chart'), {
      type: 'pie',
      data: {
        labels: ['Ingresos', 'Gastos'],
        datasets: [{
          data: [<?= $total_ingresos ?>, <?= $total_gastos ?>],
          backgroundColor: ['green','red']
        }]
      }
    });
  </script>
</body>
</html>
