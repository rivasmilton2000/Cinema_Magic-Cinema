<?php
include("../controller/administrador_session.php");
include("../conexion/conexion.php");
include("../model/model_administrar.php");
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
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                </div>
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#!">Settings</a></li>
                        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="#!">Logout</a></li>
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
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged with:</div>
                        <?php echo $_SESSION['usuario']['nombre']?>
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Movies</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a>Dashboard</a></li>
                            <li class="breadcrumb-item"><a>Movies</a></li>
                            <li class="breadcrumb-item active">Add Movies</li>
                        </ol>

                        <div class="card">
                            <div class="card-header">
                                <h4>Add Movie</h4>
                            </div>
                            <div class="card-body">
                                <form action="../controller/guardar_pelicula.php" method="post" enctype="multipart/form-data" id="add_pelicula">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="nombre_add">Movie</label>
                                            <input id="nombre_add" name="nombre_add" type="text" required="" class="form-control">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="genero_add">Genre</label>
                                            <input id="genero_add" name="genero_add" type="text" required="" class="form-control">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="duracion_add">Duration</label>
                                            <input id="duracion_add" name="duracion_add" type="text" required="" class="form-control">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="cost_add">Price</label>
                                            <input id="cost_add" name="cost_add" type="text" required="" class="form-control">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="descripcion_add">Synopsis</label>
                                            <textarea id="descripcion_add" name="descripcion_add" type="text" required="" class="form-control"></textarea>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="link_add">Link 1</label>
                                            <input id="link_add" name="link_add" type="text" required="" class="form-control">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="trailer_add">Link 2</label>
                                            <input id="trailer_add" name="trailer_add" type="text" required="" class="form-control">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="">Poster</label>
                                            <input type="file" name="imagen" accept="image/png, image/gif, image/jpeg" type="text" required="" class="form-control">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="">Background</label>
                                            <input type="file" name="imagen_bg"  accept="image/png, image/gif, image/jpeg" type="text" required="" class="form-control">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <button type="submit" class="btn btn-success" name="action">ADD MOVIE</button>
                                        </div>
                                    </div>
                                </form>
                                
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
        <script type="text/javascript" src="../js/js.js"></script>
        <script type="text/javascript" src="../js/archivo.js"></script>
        <script type="text/javascript" src="../js/materialize.min.js"></script>
    </body>
</html>
