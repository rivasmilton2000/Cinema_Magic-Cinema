<?php
session_start();

if (isset($_SESSION['usuario'])) {
    if ($_SESSION['usuario']['tipo_usuario'] != "user") {
        header('Location: ../administrador/peliculas_session.php');
        exit;
    }
} else {
    header('Location: ../iniciar_sesion.php');
    exit;
}

$host = "localhost";
$port = "5432";
$dbname = "cine_je";
$user = "postgres";
$password = "info2023";

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password";
$pdo = new PDO($dsn);

$pelicula = $_POST['pelicula'];
$hora = $_POST['hora'];
$termina = $_POST['termina'];
$sala = $_POST['sala'];
$fecha = $_POST['fecha'];
$boleto = $_POST['sol'];
$total = $_POST['total'];

$query1 = "SELECT * from peliculas where nombre=:pelicula";
$resultado1 = $pdo->prepare($query1);
$resultado1->execute([':pelicula' => $pelicula]);
$row1 = $resultado1->fetch(PDO::FETCH_ASSOC);

$folio = rand(5, 1000000);
$arr_use = $_POST["checkid"];
$compactad = serialize($arr_use);
$compactada = urlencode($compactad);

$nombre = $_SESSION['usuario']['nombre'];
$correo = $_SESSION['usuario']['correo'];

$fecha_creacion = date('Y-m-d H:i:s');

$query = "SELECT asientos, disponible, id FROM funciones WHERE pelicula = :pelicula AND hora = :hora AND sala = :sala AND fecha = :fecha ORDER BY id DESC";
$resultado = $pdo->prepare($query);
$resultado->execute([':pelicula' => $pelicula, ':hora' => $hora, ':sala' => $sala, ':fecha' => $fecha]);

$currentSeats = array();
while ($row = $resultado->fetch(PDO::FETCH_ASSOC)) {
    $currentSeats[$row['asientos']] = [
        'disponible' => $row['disponible'],
        'id' => $row['id']
    ];
}

krsort($currentSeats);

$selectedIds = array();
foreach ($arr_use as $asiento) {
    if (isset($currentSeats[$asiento])) {
        $selectedIds[] = $currentSeats[$asiento]['id'];
    }
}

foreach ($arr_use as $asiento) {
    if (isset($currentSeats[$asiento]) && ($currentSeats[$asiento]['disponible'] != 'Paid' && $currentSeats[$asiento]['disponible'] != 'Busy')) {
        $query = "UPDATE funciones SET disponible = 'Paid', recervo = :nombre, fechcompra = :fecha_creacion WHERE id = :id";
        $statement = $pdo->prepare($query);
        $statement->execute([
            ':nombre' => $nombre,
            ':fecha_creacion' => $fecha_creacion,
            ':id' => $currentSeats[$asiento]['id']
        ]);
    }
}

$query2 = "INSERT INTO pagos (folio, pelicula, fecha, sala, hora, termina, boleto, total, compactada, fecha_creacion)
           VALUES (:folio, :pelicula, :fecha, :sala, :hora, :termina, :boleto, :total, :compactada, :fecha_creacion)";
$statement2 = $pdo->prepare($query2);
$statement2->execute([':folio' => $folio, ':pelicula' => $pelicula, ':fecha' => $fecha, ':sala' => $sala, ':hora' => $hora, ':termina' => $termina, ':boleto' => $boleto, ':total' => $total, ':compactada' => $compactada, ':fecha_creacion' => $fecha_creacion]);

$query3 = "SELECT asientos, disponible FROM funciones WHERE pelicula = :pelicula AND hora = :hora AND sala = :sala AND fecha = :fecha";
$resultado3 = $pdo->prepare($query3);
$resultado3->execute([':pelicula' => $pelicula, ':hora' => $hora, ':sala' => $sala, ':fecha' => $fecha]);
$asientos = array();
while ($row3 = $resultado3->fetch(PDO::FETCH_ASSOC)) {
    $asientos[$row3['asientos']] = $row3['disponible'];
}
?>

<!DOCTYPE HTML>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Magic Cinema</title>
<link rel="icon" href="../img/logo/icon.png" type="image/png" />
<link href="templatemo_style.css" rel="stylesheet" type="text/css" />

<script type="text/javascript" src="js/jquery.min.js"></script>
<link rel="stylesheet" href="css/slimbox2.css" type="text/css" media="screen" />

<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/all.min.css">
<link rel="stylesheet" href="assets/css/animate.css">
<link rel="stylesheet" href="assets/css/flaticon.css">
<link rel="stylesheet" href="assets/css/magnific-popup.css">
<link rel="stylesheet" href="assets/css/odometer.css">
<link rel="stylesheet" href="assets/css/owl.carousel.min.css">
<link rel="stylesheet" href="assets/css/owl.theme.default.min.css">
<link rel="stylesheet" href="assets/css/nice-select.css">
<link rel="stylesheet" href="assets/css/jquery.animatedheadline.css">
<link rel="stylesheet" href="assets/css/main.css">

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script src="https://www.paypal.com/sdk/js?client-id=AZ7K7a4JnYzfyFEARufFE53wy4h4S8F9o66vlGBlcf79R4mfhOHNaod58cRir4Wbbk3Mi-iD09tc6FgC&currency=USD&locale=es_ES"></script>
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
    <!-- ==========Overlay========== -->
    <div class="overlay"></div>
    <a class="scrollToTop">
        <i class="fas fa-angle-up"></i>
    </a>
    <!-- ==========Overlay========== -->

    <!-- ==========Header-Section========== -->
    <header class="header-section">
        <div class="container">
            <div class="header-wrapper">
                <div class="logo">
                    <a>
                        <img src="assets/images/logo/logo.png" alt="logo">
                    </a>
                </div>
                <ul class="menu">
                    <li>
                        <a href="../view/usuario/peliculas_session_es.php">Inicio</a>

                    </li>
                    <!-- <li>
                        <a href="#0">blog</a>
                     
                    </li>
                    <li>
                        <a href="contact.html">contact</a>
                    </li> -->
                    <li class="header-button pr-0">
                     <a type='button'  value='Back'  onClick='history.go(-1);'>Regresar</a>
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

<!-- ==========Banner-Section========== -->
<section class="details-banner bg_img" data-background="assets/images/banner/banner01.jpg">
    <div class="container">
        <div class="details-banner-wrapper">
            <div class="details-banner-thumb">
                <img name="imagen" src="../img/peliculas/<?php echo $row1['imagen']; ?>" alt="Movie Poster">
            </div>

            <div class="details-banner-content offset-lg-3">
                <h3 class="title"><?php echo $row['nombre'];?></h3>
                <div class="tags">
                    <br>
                </div>
                <a href="#0" class="button"><?php echo $row['genero'];?></a>
                <div class="social-and-duration">
                    <!-- <div class="duration-area">
                        <div class="item">
                            <i class="fas fa-money-bill-wave"></i><span>$<?php echo $row['cost'];?></span>
                        </div>
                        <div class="item">
                            <i class="far fa-clock"></i><span><?php echo $row['duracion'];?> min</span>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==========Banner-Section========== -->

<!-- ==========Book-Section========== -->
<section class="book-section bg-one">
    <div class="container">
        <div class="book-wrapper offset-lg-3">
            <div id="paypal-button-container"></div>
            <br>
        </div>
    </div>
</section>
<!-- ==========Book-Section========== -->


   <!-- ==========Movie-Section========== -->
<section class="movie-details-section padding-top padding-bottom">
    <div class="container">
        <div class="row justify-content-center flex-wrap-reverse mb--50">

            <div class="col-lg-9 mb-50">
                <div class="movie-details">
                    <div id="" align="center">
                        <!-- Agregar el contenedor para el botón de PayPal -->
                        

                        <form id="seats-form" name="ad" method="POST" onsubmit="return limit()" action="Pago_es.php" enctype="multipart/form-data">
                            <table style="border-radius: 10px; width: 1000px;">
                                <tr>
                                    <input type="hidden" value="<?php echo $boleto; ?>" name="boleto"/>
                                    <input type="hidden" value="<?php echo $total; ?>" name="total"/>
                                    <input type="hidden" value="<?php echo $pelicula; ?>" name="pelicula"/>
                                    <input type="hidden" value="<?php echo $fecha; ?>" name="fecha"/>
                                    <input type="hidden" value="<?php echo $sala; ?>" name="sala"/>
                                    <input type="hidden" value="<?php echo $hora; ?>" name="hora"/>
                                    <input type="hidden" value="<?php echo $termina; ?>" name="termina"/>
                                    <input type="hidden" value="<?php echo $folio; ?>" name="folio"/>

                                    <align="right" width="250">
                                        <br>
                                        <b hidden style="color:white;"><h3><?php echo $pelicula; ?></h3></b>
                                        <b style="color:white;"><h3><?php echo $row1["nombre_2"];; ?></h3></b>
                                        <p></p>
                                        <label style="color:orange;">Fecha: </label><b style="color:white;"> <?php echo $fecha; ?></b>
                                        <p></p>
                                        <label style="color:orange;">Sala de Cine: </label><b style="color:white;"> <?php echo $sala; ?></b>
                                        <p></p>
                                        <label style="color:orange;">Hora de Inicio: </label><b style="color:white;"> <?php echo $hora; ?></b>
                                        <p></p>
                                        <label style="color:orange;">Hora de Finalizacion: </label><b style="color:white;"> <?php echo $termina; ?></b>
                                        <p></p>
                                        <label style="color:orange;">Ticket(s): </label><b style="color:white;"> <?php echo ($boleto != '') ? $boleto : 'N/A'; ?></b>
                                        <p></p>
                                        <label style="color:orange;">Total: </label><b style="color:white;"> $<?php echo $total; ?></b>
                                        <p></p>
                                        <label style="color:orange;">Usuario: </label><b style="color:white;"> <?php echo $nombre; ?></b>
                                        <p></p>
                                        <label style="color:orange;">Correo Electronico: </label><b style="color:white;"> <?php echo $correo; ?></b>
                                        <p></p>
                                        <label style="color:orange;">Butacas Seleccionadas: </label><b style="color:white;"> <?php echo implode(', ', $arr_use); ?></b>
                                        <p></p>

                                        
                                </tr>
                            </table>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==========Movie-Section========== -->

<!-- ==========Blog-Section========== -->
<section class="blog-section padding-top padding-bottom">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 mb-50 mb-lg-0">
                    <article>
                        <div class="post-item">
                            <div class="post-thumb">
                                <div class="owl-carousel owl-theme blog-slider">
                                    <img src="assets/images/blog/blog02.jpg" alt="blog">
                                    <img src="assets/images/blog/blog03.jpg" alt="blog">
                                    <img src="assets/images/blog/blog04.jpg" alt="blog">
                                    <img src="assets/images/blog/blog01.jpg" alt="blog">
                                </div>
                                <div class="blog-prev">
                                    <i class="flaticon-double-right-arrows-angles"></i>
                                </div>
                                <div class="blog-next">
                                    <i class="flaticon-double-right-arrows-angles"></i>
                                </div>
                            </div>
                            <div class="post-content">
                                <div class="post-header">
                                    <h4 class="title">
                                        <a>
                                            Follow the steps for the buy tickets way online.
                                        </a>
                                    </h4>
                                </div>
                                <div class="entry-content">
                                    <div class="left">
                                        <div class="authors">
                                            <h6 class="title"><a>Magic Cinema</a></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <!-- ==========Blog-Section========== -->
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
                        <i class="fab fa-instagram"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="footer-bottom">
            <div class="footer-bottom-area">
                <div class="left">
                    <p>© 2023.All Rights Reserved By <a href="#0">Magic Cinema </a></p>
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
<script>
    // Espera a que se cargue el documento
    document.addEventListener('DOMContentLoaded', function() {
        // Obtén el formulario de selección de asientos por su ID
        var seatsForm = document.getElementById('seats-form');

        // Agrega un controlador de eventos para evitar que se envíe automáticamente
        seatsForm.addEventListener('submit', function(event) {
            event.preventDefault(); // Evita el envío automático del formulario
        });
    });
</script>
<script>
    paypal.Buttons({
        createOrder: function (data, actions) {
            return actions.order.create({
                purchase_units: [
                    {
                        amount: {
                            value: '<?php echo $total; ?>'
                        }
                    }
                ]
            });
        },
        onApprove: function (data, actions) {
            return actions.order.capture().then(function (details) {
                swal("Purchase Made", "Your purchase has been completed successfully!", "success")
                    .then(function() {
                        // Actualizar asientos como pagados después de realizar el pago
                        window.location = "../view2/pdf2/reporte.php";
                    });
            });
        }
    }).render('#paypal-button-container');
</script>
</body>
</html>
