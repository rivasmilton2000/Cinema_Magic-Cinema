<?php
$host = "localhost";
$port = "5432";
$user = "postgres";
$password = "info2023";
$dbname = "cine_je";

$conexion = pg_connect("host=$host port=$port user=$user password=$password dbname=$dbname");
if (!$conexion) {
    echo "No se pudo conectar a la base de datos";
    exit();
}

pg_set_client_encoding($conexion, "utf8");