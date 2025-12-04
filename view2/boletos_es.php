<?php
$host = "localhost";
$port = "5432";
$dbname = "cine_je";
$user = "postgres";
$password = "info2023";

$connection = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

$id = $_GET['id'];
$hora = $_GET['hora'];
$sala = $_GET['sala'];
$fecha = $_GET['fecha'];

$query = "SELECT * FROM peliculas WHERE nombre='$id'";
$resultado = pg_query($connection, $query);
$row = pg_fetch_assoc($resultado);

$peli = $row['nombre'];


$query1 = "SELECT * FROM funcion WHERE pelicula='$id' AND hora='$hora' AND sala='$sala' AND fecha='$fecha'";
$resultado1 = pg_query($connection, $query1);
$row1 = pg_fetch_assoc($resultado1);


$peli = $row1['pelicula'];
$sala = $row1['sala'];
$hora = $row1['hora'];
$fecha = $row1['fecha'];

$query2 = "SELECT * FROM funciones WHERE pelicula='$peli' AND hora='$hora' AND sala='$sala' AND fecha='$fecha'";
$resultado2 = pg_query($connection, $query2);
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


    <script type="text/javascript" src="js/jquery.min.js"></script>
<link rel="stylesheet" href="css/slimbox2.css" type="text/css" media="screen" /> 
<script type="text/JavaScript" src="js/slimbox2.js"></script> 
<script type="text/JavaScript" src="funciones.js"></script>

<script language="javascript" type="text/javascript">
function clearText(field)
{
    if (field.defaultValue == field.value) field.value = '';
    else if (field.value == '') field.value = field.defaultValue;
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
                        <img  src="../img/peliculas/<?php echo $row['imagen'];?>"></td>
                </div>
                <div class="details-banner-content offset-lg-3">
                    <h3 hidden class="title"><?php echo $row['nombre'];?></h3>
                    <h3 class="title"><?php echo $row['nombre_2'];?></h3>
                    <div class="tags">
                        <br>  
                    </div>
                    <a hidden class="button"><?php echo $row['genero'];?></a>
                    <a class="button"><?php echo $row['genero_2'];?></a>
                    <div class="social-and-duration">
                        <div class="duration-area">
                            <div class="item">
                                <i class="fas fa-money-bill-wave"></i><span>$<?php echo $row['cost'];?></span>
                            </div>
                            <div class="item">
                                <i class="far fa-clock"></i><span><?php echo $row['duracion'];?> min</span>
                            </div>
                        </div>
                       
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

            <div class="tab-item active">
                                    <div class="item">
                                        <h5 class="sub-title">Sinopsis</h5>
                                        <br>
                                        <p hidden><?php echo $row['descripcion'];?> </p>
                                        <p><?php echo $row['descripcion_2'];?> </p>
                                    </div>
                                    
                                    
                                </div>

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
                    <div>

<form name="ad"    method="POST" action="asientos_es.php" enctype="multipart/form-data">
	<table id="table" >

			 	
		<td width="200">
	

              
              		

                  	
                  		<input  id="matraca" size="3" readonly="readonly"  style="color:pink" type="hidden" name="costo" value="<?php echo $row['cost']?>"/>
                    </td>
	
	






<td  align="center" >

<?php

while ($row2 = pg_fetch_assoc($resultado2)) { 
 			
 				if (empty($row1['disponible'])) {    ?>

 	<input   type="hidden" width="40" name="disp" value="" />
 					<?php  $count++;}
 					  }?>

 
 <label><h2>Comprar Boletos</h2></label><p></p>
 <input type="hidden" value="<?php echo "$count" ?>" name="cont"/>

<input id="AP" type="button"  onclick="restar()" value="-"  readonly="readonly"/> 
<input id="matraca" size="1" style="color:pink" type="text" readonly="readonly" name="boleto"value="1"/>

<input id="AP" type="button" onclick="sumar()" value="+"  readonly="readonly"/><p></p>

<label id="matraca" style="color:pink">Total:</label><input id="matraca" size="3" style="color:pink" readonly="readonly"  type="text" name="precio" value="<?php echo $row['cost']?>"/><label>Dolares</label>


	<p></p>
	
<input type="hidden" name="id" value="<?php echo $row1['pelicula'];?>" />
	<input type="hidden" name="hora" value="<?php echo $row1['hora'];?>"/>
	<input type="hidden" name="fecha" value="<?php echo $row1['fecha'];?>" />
	<input type="hidden" name="sala" value="<?php echo $row1['sala']; ?>" />

		

	<td align="center" colspan="3">
		 <button id="AP"><strong>OK</strong></button>	<p></p>
      <label>Elija el número de entradas que desee comprar.</label><p></p>
      <label>Clickee "OK" para seleccionar las butacas.</label>

	</td>

		</table>
</form>
<table>
	<tr align="right">
		

	</tr>	
</table>


   
        
        <div class="col_2 right">
         
        </div>    
        
        <div class="clear"></div>
    </div>
                            </div>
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
                                <div class="blog-next active">
                                    <i class="flaticon-double-right-arrows-angles"></i>
                                </div>
                            </div>
                            <div class="post-content">
                                <div class="post-header">
                                    <h4 class="title">
                                        <a>
                                        Sigue los pasos para comprar boletos vía online.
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
        <div class="newslater-section padding-bottom">
            <div class="container">
                <div class="newslater-container bg_img" data-background="assets/images/newslater/newslater-bg01.jpg">
                    <div class="newslater-wrapper">
                        <h5 class="cate">Magic Cinema</h5>
                        <h3 class="title">CONSIGUE LAS ENTRADAS DE FORMA SEGURA</h3>
                        <form class="newslater-form">
                        </form>
                        <p>Consigue las entradas de forma segura</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="footer-top">
                <div class="logo">
                    <a>
                        <img src="assets/images/footer/footer-logo.png" alt="footer">
                    </a>
                </div>
                <ul class="social-icons">
                    <li>
                        <a>
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </li>
                    <li>
                        <a class="active">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </li>
                    <li>
                        <a>
                            <i class="fab fa-instagram"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="footer-bottom">
                <div class="footer-bottom-area">
                    <div class="left">
                        <p>Copyright © 2020.All Rights Reserved By <a>Magic Cinema </a></p>
                    </div>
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
</body>


<!-- Mirrored from pixner.net/boleto/demo/movie-details.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 19 Jun 2023 23:57:45 GMT -->
</html>