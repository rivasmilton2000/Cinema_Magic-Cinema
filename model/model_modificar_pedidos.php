<?php

require_once("../conexion/conexion.php");

$id = $_REQUEST['id'];
$transaccion = $_POST['transaccion_add'];
$nombre = $_POST['nombre_add'];
$email = $_POST['email_add'];
$direccion = $_POST['direccion_add'];
$fecha = $_POST['fecha_add'];
$total = $_POST['total_add'];
$estado = $_POST['estado_add'];


$sql = "UPDATE pedidos SET transaccion='$transaccion', nombre='$nombre', email='$email', direccion='$direccion', fecha='$fecha', total='$total', estado='$estado' WHERE id = '$id'";

$valid = Conexion::ejecutar($sql);

if ($valid) {
	//echo "GOOD";
	header("location: ../admin/edit_purchases_sc.php");
}else{
	//echo "BAD";
	header("location: ../admin/edit_purchases_sc.php");
}

?>