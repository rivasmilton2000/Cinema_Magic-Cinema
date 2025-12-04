<?php

if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest'){
    
    require 'conexion.php';
    sleep(1);
    session_start();

    $pgsql_conn = pg_connect("host=localhost dbname=cine_je user=postgres password=info2023");
    if (!$pgsql_conn) {
        die("Error al conectarse con la base de datos: " . pg_last_error());
    }

    $usuario = pg_escape_string($pgsql_conn, $_POST['correo_iniciar_sesion']);
    $contrasena = pg_escape_string($pgsql_conn, $_POST['contrasena_iniciar_sesion']);

    // Buscar el usuario por correo
    $consulta = "SELECT * FROM login WHERE correo = '$usuario'";
    $resultado = pg_query($pgsql_conn, $consulta);
    if (!$resultado) {
        die("Error en la consulta: " . pg_last_error());
    }
    $num_rows = pg_num_rows($resultado);

    if ($num_rows == 1) {
        $datos = pg_fetch_assoc($resultado);
        // Comparar la contraseña utilizando MD5
        if (md5($contrasena) == $datos['contrasena']) {
            $_SESSION['usuario'] = $datos;
            echo json_encode(array('error'=> false,'tipo'=> $datos['tipo_usuario']));
        } else {
            echo json_encode(array('error'=> true));
        }
    } else {
        echo json_encode(array('error'=> true));
    }

    pg_close($pgsql_conn);
}

?>
