<?php

include("../conexion/conexion.php");

$nombre_add = @$_POST['nombre_add'];
$genero_add = @$_POST['genero_add'];
$duracion_add = @$_POST['duracion_add'];
$cost_add = @$_POST['cost_add'];
$descripcion_add = @$_POST['descripcion_add'];
$link_add = @$_POST['link_add'];
$trailer_add = @$_POST['trailer_add'];
$imagen = @$_FILES['imagen']['name'];
$fileImage = @$_FILES['imagen']['tmp_name'];
$imagen_bg = @$_FILES['imagen_bg']['name'];
$fileImage_bg = @$_FILES['imagen_bg']['tmp_name'];


$ruta = "../img/peliculas";
$ruta = $ruta."/".$imagen;
move_uploaded_file($fileImage, $ruta);

$ruta2 = "../img/imagen_bg";
$ruta2 = $ruta2."/".$imagen_bg;
move_uploaded_file($fileImage_bg, $ruta2);


$sql = "INSERT INTO peliculas (nombre, genero, duracion, cost, descripcion, trailer, link_pelicula, imagen, imagen_bg) VALUES
		 ('".$nombre_add."','".$genero_add."','".$duracion_add."','".$cost_add."','".$descripcion_add."','".$trailer_add."','".$link_add."','".$imagen."','".$imagen_bg."')";

$valid = Conexion::ejecutar($sql);

if ($valid) {
	// echo "good";
	header("Location: ../admin/add_movie.php?m=true");
}else{
	// echo "bad";
	header("Location: ../admin/add_movie.php?m=false");
}

?>