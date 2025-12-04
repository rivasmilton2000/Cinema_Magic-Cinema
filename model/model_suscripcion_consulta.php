
<?php
$pelicula = $_GET['idsus'];
$sql ="SELECT * FROM suscrp WHERE idsus = '{$pelicula}'";
$datos = Conexion::consultar($sql);
?>