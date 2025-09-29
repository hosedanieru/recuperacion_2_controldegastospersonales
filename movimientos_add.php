<?php
require_once 'functions.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $sql = "INSERT INTO movimientos (tipo, descripcion, monto, fecha) VALUES (?, ?, ?, ?)";
  execStmt($sql, [
    $_POST['tipo'], $_POST['descripcion'], $_POST['monto'], $_POST['fecha']
  ]);
  header("Location: movimientos_list.php");
  exit;
}
?>
<form method="post">
  Tipo: 
  <select name="tipo">
    <option value="ingreso">Ingreso</option>
    <option value="gasto">Gasto</option>
  </select><br>
  Descripción: <input name="descripcion" required><br>
  Monto: <input type="number" step="0.01" name="monto" required><br>
  Fecha: <input type="date" name="fecha" required><br>
  <button type="submit">Guardar</button>
</form>
