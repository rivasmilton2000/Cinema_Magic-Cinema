<?php
$mysqli=new mysqli("localhost","root","info2023","cine_je");


if (mysqli_connect_error()) {
	echo "Conexion Fallida:", mysqli_connect_error();
	exit();
}

?>