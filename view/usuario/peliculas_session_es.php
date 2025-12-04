<?php
include("../../controller/usuario_session.php");
include("../../conexion/conexion.php");
include("../layout/header_sesion.php");
?>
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
						<a href="peliculas_session_es.php">Inicio</a>
					</li>
					<li>
                    <li>
                        <a href="#0">Idiomas</a>
                        <ul class="submenu">
                            <li>
                                <a href="peliculas_session.php">Ingles</a>
                            </li>
                            <li>
                                <a href="peliculas_session_es.php">Español</a>
                            </li>
                        </ul>
                    <li>
                        <a href="../../articulos.php">Carrito</a>
                    </li>
					<li class="header-button pr-0">
						<a href="../../conexion/cerrar_sesion.php">Cerrar Sesión</a>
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
				<h1 class="title  cd-headline clip"><span class="d-block">Adquiere ahora</span> 
					<span class="color-theme cd-words-wrapper p-0 m-0">
						<b class="is-visible">Tickets de Pelicula</b>
						<b>Snacks</b>
						<b>Articulos</b>
					</span>
				</h1>
				<p>Venta de entradas segura y fiable. Su billete para el espectáculo en directo.</p>
			</div>
		</div>
	</section>
	<!-- ==========Banner-Section========== -->

	<!-- ==========Ticket-Search========== -->
	<section class="search-ticket-section padding-top pt-lg-0">
		<div class="container">
			<div class="search-tab bg_img" data-background="assets/images/ticket/ticket-bg01.jpg">
				<div class="row align-items-center mb--20">
					<div class="col-lg-6 mb-20">
						<div class="search-ticket-header">
							<h6 class="category">Bienvenido a Magic Cinema </h6>
							<h3 class="title">Busca distintas peliculas aquí:</h3>
						</div>
					</div>
					<div class="col-lg-6 mb-20">
						<ul class="tab-menu ticket-tab-menu">
							<li class="active">
								<div class="tab-thumb">
									<img src="assets/images/ticket/ticket-tab01.png" alt="ticket">
								</div>
								<span>Peliculas</span>
							</li>
							
						</ul>
					</div>
				</div>
				<div class="tab-area">
					<div class="tab-item active">
						
					</div>
					
					<div class="">
  <form class="ticket-search-form" action="../../controller/buscar_es.php" method="post">	
	<div class="form-group large">
		<input id="icon_prefix" class="validate" type="search" name="buscar" placeholder="Buscar..." required="">
			<button type="submit"><i class="fas fa-search"></i></button>
	</div>
   </form>
    </div>
  </form>
</div>

					<div class="tab-item">
						<form class="ticket-search-form">
							<div class="form-group large">
								<input type="text" placeholder="Search fo Events">
								<button type="submit"><i class="fas fa-search"></i></button>
							</div>
							<div class="form-group">
								<div class="thumb">
									<img src="assets/images/ticket/city.png" alt="ticket">
								</div>
								<span class="type">city</span>
								<select class="select-bar">
									<option value="london">London</option>
									<option value="dhaka">dhaka</option>
									<option value="rosario">rosario</option>
									<option value="madrid">madrid</option>
									<option value="koltaka">kolkata</option>
									<option value="rome">rome</option>
									<option value="khoksa">khoksa</option>
								</select>
							</div>
							<div class="form-group">
								<div class="thumb">
									<img src="assets/images/ticket/date.png" alt="ticket">
								</div>
								<span class="type">date</span>
								<select class="select-bar">
									<option value="26-12-19">23/10/2019</option>
									<option value="26-12-19">24/10/2019</option>
									<option value="26-12-19">25/10/2019</option>
									<option value="26-12-19">26/10/2019</option>
								</select>
							</div>
							<div class="form-group">
								<div class="thumb">
									<img src="assets/images/ticket/cinema.png" alt="ticket">
								</div>
								<span class="type">event</span>
								<select class="select-bar">
									<option value="angular">angular</option>
									<option value="startup">startup</option>
									<option value="rosario">rosario</option>
									<option value="madrid">madrid</option>
									<option value="koltaka">kolkata</option>
									<option value="Last-First">Last-First</option>
									<option value="wish">wish</option>
								</select>
							</div>
						</form>
					</div>
					<div class="tab-item">
						<form class="ticket-search-form">
							<div class="form-group large">
								<input type="text" placeholder="Search fo Sports">
								<button type="submit"><i class="fas fa-search"></i></button>
							</div>
							<div class="form-group">
								<div class="thumb">
									<img src="assets/images/ticket/city.png" alt="ticket">
								</div>
								<span class="type">city</span>
								<select class="select-bar">
									<option value="london">London</option>
									<option value="dhaka">dhaka</option>
									<option value="rosario">rosario</option>
									<option value="madrid">madrid</option>
									<option value="koltaka">kolkata</option>
									<option value="rome">rome</option>
									<option value="khoksa">khoksa</option>
								</select>
							</div>
							<div class="form-group">
								<div class="thumb">
									<img src="assets/images/ticket/date.png" alt="ticket">
								</div>
								<span class="type">date</span>
								<select class="select-bar">
									<option value="26-12-19">23/10/2019</option>
									<option value="26-12-19">24/10/2019</option>
									<option value="26-12-19">25/10/2019</option>
									<option value="26-12-19">26/10/2019</option>
								</select>
							</div>
							<div class="form-group">
								<div class="thumb">
									<img src="assets/images/ticket/cinema.png" alt="ticket">
								</div>
								<span class="type">sports</span>
								<select class="select-bar">
									<option value="football">football</option>
									<option value="cricket">cricket</option>
									<option value="cabadi">cabadi</option>
									<option value="madrid">madrid</option>
									<option value="gadon">gadon</option>
									<option value="rome">rome</option>
									<option value="khoksa">khoksa</option>
								</select>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- ==========Ticket-Search========== -->

	<!-- ==========Movie-Section========== -->
	<section class="movie-section padding-top padding-bottom">
		<div class="container">
			<div class="tab">
				<div class="section-header-2">
					<div class="left">
						<h2 class="title">Peliculas</h2>
						<p>¡No te pierdas estas peliculas!</p>
					</div>
					<ul class="tab-menu">
						<li class="active">
							En Cartelera:
						</li>
						
				</div>
				<div class="tab-area mb-30-none">
					<div class="tab-item active">
							<div class="item">
							<?php include("../../model/model_peliculas_es.php"); ?>
<!-- pelicuals -->
<div class="row" style="padding: 0px; margin: auto; text-align: center;">

<?php foreach($datos as $items){ ?>

<figure class="imghvr-shutter-in-out-vert" style="margin: 5px;">
  <img class="responsive-img" src="../../img/peliculas/<?=$items['imagen']?>" style="height: 310px; width: 220px;" alt="example-image">
  <figcaption style="background: rgba(0,0,0,0);">
    <h6 class="ih-fade-down ih-delay-sm"><?= $items['nombre_2']?></h6>
    <div class="divider" style="margin: 10px 0px;"></div>
    <p class="ih-zoom-in ih-delay-md">
      <i><?= substr($items['descripcion_2'],0,150)." ..."?></i>
    </p>
  </figcaption>
  <a href="ver_pelicula_session_es.php?pelicula=<?=$items['id']?>"></a>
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

<?php include("../../model/model_peliculas.php"); ?>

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

<?php include("../layout/footer_sesion_es.php"); ?>