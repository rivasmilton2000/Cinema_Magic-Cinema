<?php
$host = "localhost";
$port = "5432";
$user = "postgres";
$password = "info2023";
$dbname = "cine_je";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conn) {
    echo "No se pudo conectar a la base de datos";
    exit();
}

$nombre = $_POST['given_name'];
$direccion = $_POST['line1'];
$emailU = $_POST['email'];
$transaction = $_POST['numero_transaccion'];
$Ptotal = $_POST['total'];

$fecha = date('Y-m-d H:i:s', time());

$query = "INSERT INTO pedidos (transaccion, nombre, email, direccion, fecha, total, estado) VALUES ('$transaction', '$nombre', '$emailU', '$direccion', '$fecha', '$Ptotal', 'incomplete')";
$result = pg_query($conn, $query);

if ($result) {
    echo "Insert successfully";
} else {
    $error = pg_last_error($conn);
    echo "Error to insert: " . $error;
}

pg_close($conn);

?>