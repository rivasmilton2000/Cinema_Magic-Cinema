<?php

$sql = "SELECT * FROM suscrp;";
$datos = Conexion::consultar($sql);

$sqlSus = "SELECT login.id, login.nombre, login.correo, login.idsus, suscrp.noms, suscrp.descr, suscrp.foto, suscrp.status, suscrp.preci, suscrp.dura, login.status FROM login INNER JOIN suscrp ON login.idsus = suscrp.idsus ORDER BY login.id DESC;";
$datosSus = Conexion::consultar($sqlSus);

// $sqlCount = "SELECT Count(*) FROM suscrp;";
// $datosCount = Conexion::consultar($sqlCount)

?>