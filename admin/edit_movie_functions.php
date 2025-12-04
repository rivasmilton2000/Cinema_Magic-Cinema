<?php
$host = "localhost";
$port = "5432";
$dbname = "cine_je";
$user = "postgres";
$password = "info2023";

$connection = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

  if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "select * from funcion where id=".$id;
    $result = pg_query($connection, $sql);
    if (pg_num_rows($result) > 0) {
      $data = pg_fetch_assoc($result);
    }else {
      $errorMsg = 'Could not Find Any Record';
    }
  }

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
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Magic Cinema - Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3">Magic Cinema</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
               
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="../conexion/cerrar_sesion.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Modules</div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                                Users
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="users.php">View Table</a>
                                </nav>
                            </div>

                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-video"></i></div>
                                Movies
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="add_movie.php">Add Movie</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="comments.php">Table Comments</a>
                                </nav>
                            </div>

                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-clapperboard"></i></div>
                                Cinema
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="functions.php">Table Functions</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="add_movie_function.php">Add Movie Function</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="rooms.php">Table Cinema Rooms</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="add_room.php">Add Cinema Room</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="purchases_tk.php">Table Purchases</a>
                                </nav>
                            </div>
                            

                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-cart-shopping"></i></div>
                                Shopping Cart
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="products.php">Table Products</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="add_product.php">Add Product</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="categories.php">Table Categories</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="add_category.php">Add Category</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="purchases_sc.php">Table Purchases</a>
                                </nav>
                            </div>
                           
                            <div class=""></div>
                            <a class="nav-link" href="../view/administrador/peliculas_session.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                                Home
                            </a>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Start Bootstrap
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Confirm Purchase</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a>Dashboard</a></li>
                            <li class="breadcrumb-item"><a>Shopping Cart</a></li>
                            <li class="breadcrumb-item"><a>Purchases</a></li>
                            <li class="breadcrumb-item active">Confirm Purchase</li>
                        </ol>

                        <div class="card">
                            <div class="card-header">
                                <h4>Confirm Purchase</h4>
                        </div>
                        <div class="card-body">
                            <form action="" method="POST" enctype="multipart/form-data" autocomplete="off">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="pelicula">Movie:</label>
                                        <input name="pelicula" type="text" class="form-control" value="<?php echo $data['pelicula']; ?>" required="" readonly>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="sala">Cinema Room:</label>
                                        <input name="sala" type="text" class="form-control" value="<?php echo $data['sala'];?>" required="" readonly>                         
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="hora">Start Time:</label>
                                        <input name="hora" type="text" class="form-control" value="<?php echo $data['hora'];?>" required="" readonly>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="termina">Finish Time:</label>
                                        <input name="termina" type="text" class="form-control" value="<?php echo $data['termina'];?>" required="" readonly>
                                    </div>
		                            <div class="col-md-12 mb-3">
                                        <label for="fecha">Date:</label>
                                        <input name="fecha" type="text" class="form-control" value="<?php echo $data['fecha'];?>" required="" readonly></input>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="asientos">Total Seats:</label>
                                        <input name="asientos" type="text" class="form-control" required=""></input>
                                    </div>
        
                                    <div class="col-md-12 mb-3">
                                        <input type="submit" class="btn btn-success" name="guardar" value="CONFIRM"></input>
                                    </div>
                                </div>
                            </form>   
                            <?php
                            if (isset($_POST['guardar']) && $resultado) {
                                $ultimoId = obtenerUltimoIdFunciones();
                                $asientos = $_POST['asientos'];
                                $contadorAsiento = 1;
                            for ($i = 1; $i <= $asientos; $i++) {
                                $idAsiento = $ultimoId + $i;
                                $asiento = $contadorAsiento;
                                $contadorAsiento++;
                            }
                            }
                            ?>
                            </div>
                        </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>
</html>
