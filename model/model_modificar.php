<?php

require_once("../conexion/conexion.php");

$id = $_REQUEST['id'];
$nombre = $_POST['nombre_add'];
$genero = $_POST['genero_add'];
$duracion = $_POST['duracion_add'];
$cost = $_POST['cost_add'];
$descripcion = $_POST['descripcion_add'];
$link_pelicula = $_POST['link_add'];
$trailer = $_POST['trailer_add'];


$sql = "UPDATE peliculas SET nombre='$nombre', genero='$genero', duracion='$duracion', cost='$cost', descripcion='$descripcion', link_pelicula='$link_pelicula', trailer='$trailer' WHERE id = '$id'";

$valid = Conexion::ejecutar($sql);

if ($valid) {
	//echo "GOOD";
	header("location: ../admin/edit_movie.php");
}else{
	//echo "BAD";
	header("location: ../admin/edit_movie.php");
}

?>