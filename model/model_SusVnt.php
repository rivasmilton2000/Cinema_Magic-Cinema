<?php

// $sqlCount = "SELECT Count(*) FROM suscrp;";
// $datosCount = Conexion::consultar($sqlCount)


$sqlVnt = "SELECT SELECT login.id, login.nombre, login.correo, login.idsus, suscrp.noms, suscrp.descr, suscrp.foto, suscrp.status, suscrp.preci, suscrp.dura, login.status FROM login INNER JOIN suscrp ON login.idsus = suscrp.idsus ORDER BY login.id DESC; ";
$datosVnt = Conexion::consultar($sqlVnt);

$id = $_GET['id'];
$sqlSus = "SELECT * FROM suscrp  WHERE idsus= '$id';";
$datosSus = Conexion::consultar($sqlSus);
?>  