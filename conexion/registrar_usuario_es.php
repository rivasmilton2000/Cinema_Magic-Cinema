<?php

// INCLUYENDO LA CONEXION
include 'conexion.php';

// RECIBIR DATOS Y ALMACENARLOS EN VARIABLES
$nombre = $_REQUEST["nom"];
$correo = $_REQUEST["correoo"];
$contrasena = $_REQUEST["contra"];
$tipo_usuario = "user";

// Encriptar la contraseña con MD5
$hashedPassword = md5($contrasena);

// CONSULTA PARA INSERTAR REGISTROS DE USUARIOS
$sql = "INSERT INTO login (nombre, correo, contrasena, tipo_usuario) 
        VALUES ('".$nombre."', '".$correo."', '".$hashedPassword."', '".$tipo_usuario."')";

// CONFIRMANDO SI NO EXISTE OTRO CORREO IGUAL
$verificar = pg_query($pgsql_conn, "SELECT * FROM login WHERE correo = '".$correo."'");
if (pg_num_rows($verificar) > 0) {
    echo "existente";
    exit;
}

// EJECUTAR CONSULTA
$Valid = Conexion::ejecutar($sql);

if ($Valid) {
    // echo 'good';
    echo "<script>alert('ñi');window.location= '../view/iniciar_sesion_es.php'</script>";
} else {
    // echo 'bad';
    header('Location: ../view/registrar_es.php');
}

?>
