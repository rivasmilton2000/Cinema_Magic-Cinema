<?php include("../conexion/conexion.php"); ?>
<?php $page = 'peliculas'; include("layout/header.php"); ?>

<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from pixner.net/boleto/demo/index-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 19 Jun 2023 23:53:23 GMT -->

<head>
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
	<link rel="stylesheet" href="assets/css/jquery.animatedheadline.css">
	<link rel="stylesheet" href="assets/css/main.css">

	<link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">

	<title>Magic Cinema</title>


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
	<a href="#0" class="scrollToTop">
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
                        <a href="#0">IDIOMAS</a>
                        	<ul class="submenu">
                            	<li>
                                	<a href="peliculas.php">Ingles</a>
                            	</li>
                            	<li>
                                	<a href="peliculas_es.php">Español</a>
                            	</li>
                        	</ul>
                    </li>
                    <li>
                        <a href="../index_es.php">PAGINA PRINCIPAL</a>
                    </li>
                    <li>
                        <a href="iniciar_sesion_es.php">INICIAR SESION</a>
                    </li>
                    <li>
                        <a href="registrate_es.php">REGISTRARSE</a>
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
	<section class="banner-section">
		<div class="banner-bg bg_img bg-fixed" data-background="assets/images/banner/banner01.jpg"></div>
		<div class="container">
			<div class="banner-content">
				<h1 class="title  cd-headline clip"><span class="d-block">compra ahora</span> 
					<span class="color-theme cd-words-wrapper p-0 m-0">
						<b class="is-visible">Entradas de cine</b>
						<b>Articulos</b>
					</span>
				</h1>
				<p>Venta de entradas segura y fiable. Su billete para el espectáculo en directo.Tu tiquet para el entretenimiento en vivo</p>
			</div>
		</div>
	</section>
	<!-- ==========Banner-Section========== -->			
			
	<!-- ==========Ticket-Search========== -->

	<!-- ==========Movie-Section========== -->
	<section class="movie-section padding-top padding-bottom">
		<div class="container">
			<div class="tab">
				<div class="section-header-2">
					<div class="left">
						<h2 class="title">Peliculas</h2>
						<p>No te pierdas estas peliculas</p>
					</div>
					<ul class="tab-menu">
						<li class="active">
							Ahora mostrando
						</li>
						
				</div>
				<div class="tab-area mb-30-none">
					<div class="tab-item active">
							<div class="item">
							<?php include("../../model/model_peliculas_es.php"); ?>
<!-- pelicuals -->
<?php include("../model/model_peliculas_es.php"); ?>

<div class="row" style="padding: 0px; margin: auto; text-align: center;">

<?php foreach($datos as $items){ ?>

<figure class="imghvr-shutter-in-out-vert" style="margin: 5px;">
  <img class="responsive-img" src="../img/peliculas/<?=$items['imagen']?>" style="height: 310px; width: 220px;" alt="example-image">
  <figcaption style="background: rgba(0,0,0,0);">
    <h6 class="ih-fade-down ih-delay-sm"><?= $items['nombre_2']?></h6>
    <div class="divider" style="margin: 10px 0px;"></div>
    <p class="ih-zoom-in ih-delay-md">
      <i><?= substr($items['descripcion_2'],0,150)." ..."?></i>
    </p>
  </figcaption>
  <a href="ver_pelicula_es.php?pelicula=<?=$items['id']?>"></a>
</figure>

<?php }?>

</div>
						</div>
					</div>
				</div>
	</section>
	<!-- ==========Movie-Section========== -->

	<script src="assets/js/jquery-3.3.1.min.js"></script>
	<script src="assets/js/modernizr-3.6.0.min.js"></script>
	<script src="assets/js/plugins.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>
	<script src="assets/js/heandline.js"></script>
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


<!-- Mirrored from pixner.net/boleto/demo/index-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 19 Jun 2023 23:55:04 GMT -->

</html>












<!-- index viejo
<br>

<div class="row container">
	<form class="col s12" action="../../controller/buscar.php" method="post">
		<div class="row">
			<div class="input-field col s12 l12 center">
		<a href="peliculas_session.php"><img src="../../img/logo/logo.png" alt=""></a>
			</div>
			<div class="input-field col s12 l12 white">
				<i class="material-icons prefix">search</i>
				<input id="icon_prefix" class="validate" type="search" name="buscar" placeholder="Search..." required="">
			</div>
		<center><button class="btn waves-effect orange darken-4 center" type="submit">Search</button></center>
		</div>
	</form>
</div>

<br>

<?php include("../../model/model_peliculas_es.php"); ?>

<div class="row" style="padding: 0px; margin: auto; text-align: center;">

<?php foreach ($datos as $items) { ?>

<figure class="imghvr-shutter-in-out-vert" style="margin: 5px;">
  <img class="responsive-img" src="../../img/peliculas/<?= $items['imagen'] ?>" style="height: 310px; width: 220px;" alt="example-image">
  <figcaption style="background: rgba(0,0,0,0);">
	<h6 class="ih-fade-down ih-delay-sm"><?= $items['nombre'] ?></h6>
	<div class="divider" style="margin: 10px 0px;"></div>
	<p class="ih-zoom-in ih-delay-md">
	  <i><?= substr($items['descripcion'], 0, 150) . " ..." ?></i>
	</p>
  </figcaption>
  <a href="ver_pelicula_session.php?pelicula=<?= $items['id'] ?>"></a>
</figure>

<?php } ?>

</div> -->

<?php include("../layout/footer_sesion.php"); ?>