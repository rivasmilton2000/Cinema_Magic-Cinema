<?php
if (isset($_GET)) {
    if (!empty($_GET['accion']) && !empty($_GET['id'])) {
        $host = "localhost";
        $port = "5432";
        $dbname = "cine_je";
        $user = "postgres";
        $password = "info2023";

        $conexion = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
        if (!$conexion) {
            die("Error en la conexión: " . pg_last_error());
        }

        $id = $_GET['id'];
        if ($_GET['accion'] == 'pro') {
            $query = pg_query($conexion, "DELETE FROM productos WHERE id = $id");
            if ($query) {
                header('Location: ../../admin/products.php');
            }
        }
        if ($_GET['accion'] == 'cli') {
            $query = pg_query($conexion, "DELETE FROM categorias WHERE id = $id");
            if ($query) {
                header('Location: ../../admin/categories.php');
            }
        }
    }
}
?>