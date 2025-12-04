<?php
$host = "localhost";
$port = "5432";
$dbname = "cine_je";
$user = "postgres";
$password = "info2023";

$conexion = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conexion) {
    echo "Error al conectar a la base de datos.";
    die();
}

if (isset($_POST)) {
    if ($_POST['action'] == 'buscar') {
        $array['datos'] = array();
        $total = 0;
        for ($i=0; $i < count($_POST['data']); $i++) { 
            $id = $_POST['data'][$i]['id'];
            $query = pg_query($conexion, "SELECT * FROM productos WHERE id = $id");
            $result = pg_fetch_assoc($query);
            $data['id'] = $result['id'];
            $data['image'] = $result['imagen'];
            $data['precio'] = $result['precio_normal'];
            $data['nombre'] = $result['nombre'];
            $data['descripcion'] = $result['descripcion'];
            $total = $total + $result['precio_normal'];
            array_push($array['datos'], $data);
        }
        $array['total'] = $total;
        echo json_encode($array, JSON_UNESCAPED_UNICODE);
        die();
    }
}
?>