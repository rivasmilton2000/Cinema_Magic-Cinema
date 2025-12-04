<?php


$id=$_POST['id'];
$hora=$_POST['hora'];
$sala=$_POST['sala'];
$fecha=$_POST['fecha'];
$boleto=$_POST['boleto'];
$total=$_POST['precio'];


$host = "localhost";
$port = "5432";
$dbname = "cine_je";
$user = "postgres";
$password = "info2023";

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password";
$pdo = new PDO($dsn);

$query="SELECT * from funcion where pelicula='$id' And hora='$hora' and 
sala='$sala' and fecha='$fecha'";

$resultado=$pdo->query($query);
$row=$resultado->fetch(PDO::FETCH_ASSOC);

$peli=$row['pelicula'];
$sala=$row['sala'];
$horas=$row['hora'];
$termina=$row['termina'];
$fecha=$row['fecha'];



$query1 = "SELECT * FROM funciones 
           WHERE pelicula='$peli' 
           AND hora='$hora' 
           AND sala='$sala' 
           AND fecha='$fecha'
           ORDER BY id";
$resultado1 = $pdo->query($query1);


$query2="SELECT * from peliculas where nombre='$id'";
$resultado2=$pdo->query($query2);
$row2=$resultado2->fetch(PDO::FETCH_ASSOC);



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
<!-- ==========Cambiar nombre a las imagenes asiento========== -->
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


    <!-- ==========Book-Section========== -->
    <section class="book-section bg-one">
        <div class="container">

        </div>
    </section>
    <!-- ==========Book-Section========== -->

      <!-- ==========Movie-Section========== -->
      <section class="movie-details-section padding-top padding-bottom">
        <div class="container">
            <div class="row justify-content-center flex-wrap-reverse mb--50">
    
			<div id="" align="center">

<form name="ad"  method="POST" onsubmit="return limit()" action="Pago_es.php" enctype="multipart/form-data"/>




   
	   <input type="hidden" value="<?php  echo $boleto; ?>" name="sol"/>

	   <input type="hidden" value="<?php  echo $total; ?>" name="total"/>
	   <input type="hidden" value="<?php  echo $id; ?>" name="pelicula"/>
	   <input type="hidden" value="<?php  echo $fecha; ?>" name="fecha"/>
	   <input type="hidden" value="<?php  echo $sala; ?>" name="sala"/>
	   <input type="hidden" value="<?php  echo $hora; ?>" name="hora"/>
	   <input type="hidden" value="<?php  echo $termina; ?>" name="termina"/>


<table align="center" >



	<tr>
	<td colspan="4">
		

   
   <img width="150" height="200" name="imagen" src="../img/peliculas/<?php echo $row2['imagen'];?>"><p></p>


	</td>
	<td colspan="6">
			<b hidden style="color:white;"><?php echo "$peli"; ?></b><p></p>
            <b style="color:white;"><?php echo $row2['nombre_2'];?></b><p></p>
   <label style="color:#fbcf4c;">Fecha: </label><b style="color:white;"> <?php echo "$fecha"; ?></b><p></p>
   <label style="color:#fbcf4c;">Sala de Cine: </label><b style="color:white;"> <?php echo "$sala"; ?></b><p></p>
   <label style="color:#fbcf4c;">Hora de Inicio: </label><b style="color:white;"> <?php echo "$hora"; ?></b><p></p>
   <label style="color:#fbcf4c;">Hora de Finalizacion: </label><b style="color:white;"> <?php echo "$termina"; ?></b><p></p>
	</td>
		
		<td  align="right" colspan="15" >
	   
	   <img src="imag/seat_0.png"><label style="color:white;"> Vacio</label>
	   
	   <img src="imag/seat_1.png"><label style="color:white;"> Ocupado</label>
	   
	   <img src="imag/seat_5.png"><label style="color:white;"> Seleccionado</label><br><p></p><p>

<strong><h1><label style="color:#fbcf4c">Elija <?php  echo $boleto; ?> Butaca(s)</label></h1></strong>
	   

   </td><br>
	</tr>

   <?php  $count=0; while ($row1=$resultado1->fetch(PDO::FETCH_ASSOC)){ ?> 
			<?php if ($count<25) { $count++;?>

	<?php if (empty($row1['disponible'])) { ?>
	<td align="center" >
    <br>
    <label for="checkbox_<?php echo $row1['asientos']; ?>">
  <input id="checkbox_<?php echo $row1['asientos']; ?>" hidden type="checkbox" name="checkid[]" onchange="limitar(this, 'imagen_<?php echo $row1['asientos']; ?>');" value="<?php echo $row1['asientos'];  ?>">
  <img id="imagen_<?php echo $row1['asientos']; ?>" src="imag/seat_0.png" width="30" >
  <br><span style="imag/seat_5.png"><?php echo $row1['asientos']; ?></span>
</label>
	
	<?php }else{?>

<td align="center" >
<br>
<img  width="30"  src="imag/seat_1.png"  name="imagen"  >
<br><label style=color:red ><?php echo $row1['asientos'];?></label></img>

</td>
   <?php } ?>
	<?php }else{  ?>
				

		<tr></tr>



   <?php $count=0;	} ?>


   <?php 	}?>
	   


				   
			<tr>
				<td align="center" colspan="25"><p></p><br><br>
				<input id="AP" type="submit" value="REALIZAR PAGO"/><p></p>
					<img width="1000" height="50" src="imag/screen.png">
				</td>
			</tr>
   </table>
	</form>		








<table>
   <br><br>
   <tr>
		   <td>
			   
<a href="boletos_es.php?id=<?php echo $row['pelicula'];?>&hora=<?php 
echo $row['hora'];?>&fecha=<?php echo $row['fecha'];?>&sala=<?php echo 
$row['sala']; ?>"></a>


	   



		   </td>


   </tr>
	

</table>

  
	   
	 
	   
	   <div class="clear"></div>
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
        <div class="newslater-section padding-bottom">
            <div class="container">
                <div class="newslater-container bg_img" data-background="assets/images/newslater/newslater-bg01.jpg">
                    <div class="newslater-wrapper">
                        <h5 class="cate">Magic Cinema</h5>
                        <h3 class="title">Securely get the tickets you want</h3>
                        <form class="newslater-form">
                        </form>
                        <p>Secure get the tickets</p>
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