<?php include("../layout/header_sesion.php"); ?>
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

	<title>Boleto - Online Ticket Booking Website HTML Template</title>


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
					<a href="index.html">
						<img src="assets/images/logo/logo.png" alt="logo">
					</a>
				</div>
				<ul class="menu">
				<li>
								<a href="index.html">Home</a>
							</li>
					
					<!-- <li>
						<a href="contact.html">contact</a>
					</li> -->
					<li class="header-button pr-0">
						<a href="#">Log out</a>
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
	<section class="movie-section padding-top padding-bottom">
		<div class="container">
			<div class="tab">
				<div class="section-header-2">
					<div class="left">

                    <table>
                <td>
                    <table align="center">
                        <form name="createfuncion"  onsubmit="return formu(this)" method="POST" action="savefuncion.php" enctype="multipart/form-data">
                            <tr>
                                <td colspan="7" align="center"><center><h1>Create Functions</h1></center></td>
                            </tr>
                            <tr>
                                <?php
                                $host = "localhost";
                                $port = "5432";
                                $dbname = "cine_je";
                                $user = "postgres";
                                $password = "info2023";

                                $connection = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

                                $query = "SELECT * FROM peliculas";
                                $resultado = pg_query($connection, $query);

                                $query1 = "SELECT * FROM salas";
                                $resultado1 = pg_query($connection, $query1);

                                $query2 = "SELECT * FROM peliculas";
                                $resultado2 = pg_query($connection, $query2);

                                $query3 = "SELECT * FROM funcion";
                                $resultado3 = pg_query($connection, $query3);
                                ?>
                                <td align="left" valign="top" height="100">
                                    <strong style="color:orange">MOVIES</strong><p></p>
                                    <?php while ($row = pg_fetch_assoc($resultado)) { ?>                
                                    <input type="radio" style="width:20px;height:20px" name="pelicula" value="<?php echo $row['nombre']; ?>"><strong><?php echo $row['nombre']; ?></strong>
                                    <p></p>    
                                    <?php } ?>
                                </td>
                                <td align="left" valign="top">
                                    <strong style="color:orange">DURATION</strong><p></p>
                                    <?php while ($row2 = pg_fetch_assoc($resultado2)) { ?>
                                    <strong><?php echo $row2['duracion']; ?><br><br></strong>
                                    <input type="hidden" value="<?php echo $row2['duracion']; ?>" name="duracion">
                                    <?php } ?>
                                </td>
                                <td align="left" valign="top">
                                    <strong style="color:orange">ROOM</strong><p></p>
                                    <?php while ($row1 = pg_fetch_assoc($resultado1)) { ?>
                                    <input type="radio" style="width:20px;height:20px" name="sala" value="<?php echo $row1['nombre']; ?>">
                                    <strong><?php echo $row1['nombre']; ?></strong> <p></p>
                                    <?php } ?>
                                </td>
                                <td align="left" valign="top">
                                    <strong style="color:orange">TIME</strong><p></p>
                                    <input type="time" name="hora" value="11:00"><p></p>
                                </td>
                                <td align="left" valign="top">
                                    <strong style="color:orange">FINISH</strong><p></p>
                                    <input type="time" name="termina" value="11:00"><p></p>
                                </td>
                                <td align="left" valign="top">
                                    <strong style="color:orange">DATE</strong><p></p>
                                    <input type="date" name="fecha">
                                </td>
                            </tr>
                            <tr>
                                
                                <td colspan="6"> 
                                <br>
                                <br>
                              
                              
                                    <center>
                                        <input type="submit" name="guardar" value="SUBMIT" />
                                        <button type="reset">CANCEL</button>
                                    </center>
                                </td>
                            </tr>
                        </form>
                    </table>

                    <table align="center" width="900">
                        <td colspan="6"><center><h1 style="color:red">Functions Created</h1></center></td>
                        <div>
                            <tr>
                                <td><strong style="color:orange">MOVIE</strong></td>
                                <td><strong style="color:orange">ROOM</strong></td>
                                <td><strong style="color:orange">DURATION</strong></td>
                                <td><strong style="color:orange">TIME</strong></td>
                                <td><strong style="color:orange">END</strong></td>
                                <td><strong style="color:orange">DATE</strong></td>
                            </tr>
                        </div>
                        <tr>
                            <?php while ($row3 = pg_fetch_assoc($resultado3)) { ?>
                            <td >
                                <strong><?php echo $row3['pelicula']; ?></strong>
                            </td>
                            <td align="left" valign="top" width="100">
                                <strong><?php echo $row3['sala']; ?></strong>
                            </td>
                            <td align="left" valign="top">
                                <strong><?php echo $row3['duracion']; ?></strong>
                            </td>
                            <td align="left" valign="top">
                                <strong><?php echo $row3['hora']; ?></strong>
                            </td>
                            <td align="left" valign="top">
                                <strong><?php echo $row3['termina']; ?></strong>
                            </td>
                            <td >
                                <strong><?php echo $row3['fecha']; ?></strong>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </td>
            </table>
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

<?php include("../layout/footer_sesion.php"); ?>