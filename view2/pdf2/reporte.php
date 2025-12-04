<?php
require('fpdf186/fpdf.php');
include('../view2/pago.php');

// Conectarse a la base de datos
$conexion = pg_connect("host=localhost dbname=cine_je user=postgres password=info2023");

// Consulta a la base de datos para obtener los datos necesarios
$query = "SELECT * FROM pagos ORDER BY id DESC LIMIT 1";
$resultado = pg_query($conexion, $query,);

// Crear el objeto FPDF
$pdf = new FPDF();

// Agregar una página
$pdf->AddPage();

// Establecer la fuente y el tamaño del texto para los datos
$pdf->SetFont('Arial', '', 10);

// Encabezado de la factura
$pdf->Cell(120, 10, '', 0, 0);
$pdf->Cell(50, 10, 'Facture No. 001', 0, 1, 'R');
$pdf->Ln(10);
$pdf->Cell(120, 10, 'Magic Cinema', 0, 0);
$pdf->Cell(50, 10, 'Date: '.date('d/m/Y'), 0, 1, 'R');
$pdf->Cell(120, 10, 'Av. Siempre Viva 123', 0, 0);
$pdf->Cell(50, 10, 'Hour: '.date('H:i:s'), 0, 1, 'R');
$pdf->Cell(120, 10, 'Santa Tecla, SV', 0, 0);
$pdf->Ln(10);

// Establecer el color de fondo y de borde de las celdas
$pdf->SetFillColor(230, 230, 230);
$pdf->SetDrawColor(0, 0, 0);

// Encabezado de la tabla
$pdf->Cell(30, 10, 'Invoice', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Movie', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Date', 1, 0, 'C', true);
$pdf->Cell(25, 10, 'Cinema room', 1, 0, 'C', true);
$pdf->Cell(20, 10, 'Hour', 1, 0, 'C', true);
$pdf->Cell(20, 10, 'Seats', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Total', 1, 1, 'C', true);


// Establecer el color de fondo de las celdas de los datos
$pdf->SetFillColor(255, 255, 255);


// Recorrer los resultados de la consulta
while ($fila = pg_fetch_assoc($resultado)) {
    // Datos de la tabla
    $pdf->Cell(30, 10, $fila['folio'], 1, 0, 'C', true);
    $pdf->Cell(40, 10, $fila['pelicula'], 1, 0, 'L', true);
    $pdf->Cell(30, 10, $fila['fecha'], 1, 0, 'R', true);
    $pdf->Cell(25, 10, $fila['sala'], 1, 0, 'R', true);
    $pdf->Cell(20, 10, $fila['hora'], 1, 0, 'R', true);
    $pdf->Cell(20, 10, $fila['boleto'], 1, 0, 'R', true);
    $pdf->Cell(30, 10, '$'.$fila['total'], 1, 1, 'R', true);
}






// Generar el reporte PDF
$pdf->Output('Invoice.pdf', 'D');

// Cerrar la conexión a la base de datos
pg_close($conexion);
?>