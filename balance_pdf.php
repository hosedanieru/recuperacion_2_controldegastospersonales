<?php
require_once 'functions.php';
require('fpdf/fpdf.php');

$movs = fetchAll("SELECT * FROM movimientos ORDER BY fecha DESC");

$total_ingresos = fetchAll("SELECT SUM(monto) as total FROM movimientos WHERE tipo='ingreso'")[0]['total'] ?? 0;
$total_gastos = fetchAll("SELECT SUM(monto) as total FROM movimientos WHERE tipo='gasto'")[0]['total'] ?? 0;
$balance = $total_ingresos - $total_gastos;

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Balance de Gastos Personales',0,1,'C');

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,"Ingresos: ".number_format($total_ingresos,2),0,1);
$pdf->Cell(0,10,"Gastos: ".number_format($total_gastos,2),0,1);
$pdf->Cell(0,10,"Balance: ".number_format($balance,2),0,1);

$pdf->Ln(10);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(40,8,'Fecha',1);
$pdf->Cell(30,8,'Tipo',1);
$pdf->Cell(80,8,'Descripcion',1);
$pdf->Cell(30,8,'Monto',1);
$pdf->Ln();

$pdf->SetFont('Arial','',10);
foreach($movs as $m){
  $pdf->Cell(40,8,$m['fecha'],1);
  $pdf->Cell(30,8,ucfirst($m['tipo']),1);
  $pdf->Cell(80,8,substr($m['descripcion'],0,25),1);
  $pdf->Cell(30,8,number_format($m['monto'],2),1,0,'R');
  $pdf->Ln();
}

$pdf->Output('D','balance.pdf');
