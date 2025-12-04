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

require_once "conexion/conexioncarrito.php";
include("controller/usuario_session.php");

?>

<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from pixner.net/boleto/demo/popcorn.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 19 Jun 2023 23:57:56 GMT -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Favicon-->
    <link rel="icon" href="img/logo/icon.png" type="image/png" />
    <!-- Bootstrap icons-->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" /> -->
    <!-- Core theme CSS (includes Bootstrap)-->

    <link href="css/estiloscarrito.css" rel="stylesheet" />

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

    <title>Boleto - Online Ticket Booking Website HTML Template</title>


</head>

<body>
<a href="#" class="btn-flotante" id="btnCarrito">Cart <span class="badge bg-success" id="carrito">0</span></a>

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
    <!-- ==========Overlay========== -->

    <!-- ==========Overlay========== -->

<!-- ==========Header-Section========== -->
<header class="header-section">
		<div class="container">
			<div class="header-wrapper">
				<div class="logo">
					
						<img src="assets/images/logo/logo.png" alt="logo">
					
				</div>
				<ul class="menu">
					<li>
                    <a type='button' class="btn blue  darken-4" value='Back' onClick='history.go(-1);'>Back</a>
					</li>
					<li class="header-button pr-0">
						<a href="conexion/cerrar_sesion.php">Log out</a>
					</li>
				</ul>
				<div class="header-bar d-lg-none">
					<span></span>
					<span></span>
					<span></span>
				</div>
			</div>
		</div>
	</header>
	<!-- ==========Header-Section========== -->





    <!-- ==========Movie-Section========== -->
    <div class="movie-facility padding-bottom padding-top center">
        <div class="container center">
            <div class="row">
                <div class="col-lg-8">
                    <div class="section-header-3">
                        <span class="cate">You're hungry</span>
                        <h2 class="title">we have food</h2>
                        <p>Prebook Your Meal and Save More!</p>
                    </div>
                    <div class="grid--area">
                        <ul class="filter">
                            


                            <a href="#" class="nav-link btn btn-outline-dark mt-auto" category="all">All</a>
                        <?php
                        $query = pg_query($conexion, "SELECT * FROM categorias");
                        while ($data = pg_fetch_assoc($query)) { ?>
                            <a href="#" class="nav-link btn btn-outline-dark mt-auto" class="" category="<?php echo $data['categoria']; ?>"><?php echo $data['categoria']; ?></a>
                        <?php } ?>
                        </ul>
                        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                            <?php
                            $query = pg_query($conexion, "SELECT p.*, c.id AS id_cat, c.categoria FROM productos p INNER JOIN categorias c ON c.id = p.id_categoria");
                            $result = pg_num_rows($query);
                            if ($result > 0) {
                                while ($data = pg_fetch_assoc($query)) { ?>
                                    <div class="col mb-5 productos" category="<?php echo $data['categoria']; ?>">
                                        <div class="card h-100">
                                            <!-- Sale badge-->
                                            <!-- Product image-->
                                            <img class="card-img-top" width="200" height="300"
                                                src="assets/img/<?php echo $data['imagen']; ?>" alt="..." />
                                            <!-- Product details-->
                                            <div class="card-body p-4">
                                                <div class="text-center">
                                                    <!-- Product name-->
                                                    <h5 class="fw-bolder">
                                                        <?php echo $data['nombre'] ?>
                                                    </h5>
                                                    <p>
                                                        <?php echo $data['descripcion']; ?>
                                                    </p>
                                                    <!-- Product reviews-->
                                                    <!-- Product price-->
                                                    <span class="span">$
                                                        <?php echo $data['precio_normal'] ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <!-- Product actions-->
                                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                                <div class="text-center"><a class="btn btn-outline-dark mt-auto agregar"
                                                        data-id="<?php echo $data['id']; ?>" href="#">Add</a></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php }
                            } ?>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- ==========Movie-Section========== -->

    <!-- ==========Newslater-Section========== -->
    <footer class="footer-section">

        <div class="container">
            <div class="footer-top">
                <div class="logo">
                    <a href="index-1.html">
                        <img src="assets/images/footer/footer-logo.png" alt="footer">
                    </a>
                </div>
                <ul class="social-icons">
                    <li>
                        <a href="#0">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#0" class="active">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#0">
                            <i class="fab fa-pinterest-p"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#0">
                            <i class="fab fa-google"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#0">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="footer-bottom">
                <div class="footer-bottom-area">
                    <div class="left">
                        <p>Copyright © 2020.All Rights Reserved By <a href="#0">Boleto </a></p>
                    </div>
                    <ul class="links">
                        <li>
                            <a href="#0">About</a>
                        </li>
                        <li>
                            <a href="#0">Terms Of Use</a>
                        </li>
                        <li>
                            <a href="#0">Privacy Policy</a>
                        </li>
                        <li>
                            <a href="#0">FAQ</a>
                        </li>
                        <li>
                            <a href="#0">Feedback</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <!-- ==========Newslater-Section========== -->

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/jquerycarrito-3.6.0.min.js"></script>
    <script src="js/scriptscarrito.js"></script>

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


<!-- Mirrored from pixner.net/boleto/demo/popcorn.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 19 Jun 2023 23:58:17 GMT -->

</html>