<?php
    $host = "localhost";
    $port = "5432";
    $dbname = "cine_je";
    $user = "postgres";
    $password = "info2023";

    $connection = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

    // Función para obtener todas las películas
    function obtenerPeliculas() {
        global $connection;
        $query = "SELECT * FROM peliculas";
        $resultado = pg_query($connection, $query);
        return $resultado;
    }

    // Función para obtener todas las salas
    function obtenerSalas() {
        global $connection;
        $query = "SELECT * FROM salas";
        $resultado = pg_query($connection, $query);
        return $resultado;
    }

    // Función para obtener el último valor de id utilizado en la tabla funciones
    function obtenerUltimoIdFunciones() {
        global $connection;
        $query = "SELECT MAX(id) AS max_id FROM funciones";
        $resultado = pg_query($connection, $query);
        $row = pg_fetch_assoc($resultado);
        $ultimoId = $row['max_id'];
        return $ultimoId;
    }

    // Función para insertar una nueva función
    function insertarFuncion($pelicula, $sala, $hora, $termina, $asientos, $fecha, $ultimoId) {
        global $connection;
        $contadorFuncion = 1;
        $contadorAsiento = 1;
        for ($i = 1; $i <= $asientos; $i++) {
            $id = $ultimoId + $contadorFuncion;
            $asiento = $contadorAsiento;
            $query = "INSERT INTO funciones (id, pelicula, sala, hora, termina, fecha, asientos) VALUES ('$id', '$pelicula', '$sala', '$hora', '$termina', '$fecha', $asiento)";
            $resultado = pg_query($connection, $query);
            if (!$resultado) {
                return false;
            }
            $contadorFuncion++;
            $contadorAsiento++;
        }
        return true;
    }

    // Procesar el formulario de inserción
    if (isset($_POST['guardar'])) {
        $pelicula = $_POST['pelicula'];
        $sala = $_POST['sala'];
        $hora = $_POST['hora'];
        $termina = $_POST['termina'];
        $asientos = $_POST['asientos'];
        $fecha = $_POST['fecha'];

        // Obtener el último id utilizado en la tabla funciones
        $ultimoId = obtenerUltimoIdFunciones();

        $resultado = insertarFuncion($pelicula, $sala, $hora, $termina, $asientos, $fecha, $ultimoId);

        if ($resultado) {
            echo "<script>mostrarAlerta();</script>";
        } else {
            echo "Error al insertar las funciones: " . pg_last_error($connection);
        }
    }
    ?>

<!DOCTYPE html>
<html lang="en">


<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from pixner.net/boleto/demo/sign-in.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 21 Apr 2023 21:52:17 GMT -->
<head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/odometer.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/main.css">

    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">

    
    <script>
    function mostrarAlerta() {
        alert("Funciones insertadas exitosamente.");
    }
    </script>


</head>

<body>
    <!-- ==========Preloader========== -->
    <div class="preloader">
        <div class="preloader-inner">
            <div class="preloader-icon">
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
    <!-- ==========Preloader========== -->
    
    <!-- ==========Sign-In-Section========== -->
    <section class="account-section bg_img" data-background="assets/images/account/account-bg.jpg">
        <div class="container">
            <div class="padding-top padding-bottom">
                <div class="account-area">
                    <h1>Create Functions</h1>
    <form method="POST">
        <label>Movie:</label>
        <select name="pelicula">
            <?php
            $peliculas = obtenerPeliculas();
            while ($row = pg_fetch_assoc($peliculas)) {
                echo "<option value='" . $row['nombre'] . "'>" . $row['nombre'] . "</option>";
            }
            ?>
        </select><br><br>

        <label>Room:</label>
        <select name="sala">
            <?php
            $salas = obtenerSalas();
            while ($row = pg_fetch_assoc($salas)) {
                echo "<option value='" . $row['nombre'] . "'>" . $row['nombre'] . "</option>";
            }
            ?>
        </select><br><br>

        <label>Time:</label>
        <input type="time" name="hora" required><br><br>

        <label>Finish:</label>
        <input type="time" name="termina" required><br><br>

        <label>Sits:</label>
        <input type="number" name="asientos" required><br><br>

        <label>Date:</label>
        <input type="date" name="fecha" required><br><br>

        <input type="submit" name="guardar" value="Save">
    </form>

    <?php
    if (isset($_POST['guardar']) && $resultado) {
        echo "<h2>Asientos:</h2>";
        $ultimoId = obtenerUltimoIdFunciones();
        $asientos = $_POST['asientos'];
        $contadorAsiento = 1;
        for ($i = 1; $i <= $asientos; $i++) {
            $idAsiento = $ultimoId + $i;
            $asiento = $contadorAsiento;
            echo "<p>Asiento " . $idAsiento . " - Butaca" . $asiento . "</p>";
            $contadorAsiento++;
        }
    }
    ?>
                    
                   

    <!-- ==========Sign-In-Section========== -->


    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/modernizr-3.6.0.min.js"></script>
    <script src="assets/js/plugins.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/isotope.pkgd.min.js"></script>
    <script src="assets/js/magnific-popup.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/countdown.min.js"></script>
    <script src="assets/js/odometer.min.js"></script>
    <script src="assets/js/viewport.jquery.js"></script>
    <script src="assets/js/nice-select.js"></script>
    <script src="assets/js/main.js"></script>
</body>


