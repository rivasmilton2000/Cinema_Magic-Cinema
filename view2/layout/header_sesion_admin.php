<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Magic Cinema</title>
  <link rel="stylesheet" type="text/css" href="../../css/estilos.css">
	<link rel="stylesheet" href="../../css/imagehover.min.css">
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<link type="text/css" rel="stylesheet" href="../../css/materialize.min.css"  media="screen,projection"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<script type="text/javascript" src="../../js/jquery-3.4.1.js"></script>

	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">

	<link rel="icon" href="../../img/logo/icon.png" type="image/png" />
</head>
<body>

<div>
  <ul id="slide-out" class="sidenav">
    <li><div class="user-view">
      <div class="background">
        <img src="../../img/inicio/andromeda.jpg">
      </div>
      <a href="#user"><img class="circle" src="../../img/inicio/desconocido.jpg"></a>
      <a href="#name"><span class="white-text name"><?php echo $_SESSION['usuario']['correo']?></span></a>
      <a href="#email"><span class="white-text email">Welcome <?php echo $_SESSION['usuario']['nombre']?></span></a>
    </div></li> 
    <li><a href="peliculas_session.php"><i class="fas fa-video"></i> Movies</a></li>
    <li><a href="administrar.php"><i class="fas fa-user-cog"></i> Manage</a></li>
    <li><a href="add_pelicula.php"><i class="fas fa-file-video"></i> Add Movie</a></li>
    <li><a href="../../view2/agregarasientos.php"><i class="fas fa-film"></i> Create hall</a></li>
    <li><a href="../../view2/createfuncion.php"><i class="fas fa-film"></i> Create function</a></li>
    <li><a href="../carrito/categorias.php"><i class="fas fa-cart-arrow-down"></i> Carrito</a></li>
    <li><a href="../carrito/productos.php"><i class="fas fa-cart-plus"></i> Carrito Products</a></li>
    <!--<li><a href="../contacto.php"><i class="far fa-address-card"></i> Contacto</a></li>-->
    <li><div class="divider"></div></li>
    <li><a class="subheader">Options</a></li>
    <li><a class="waves-effect" href="../../conexion/cerrar_sesion.php">Log Out</a></li>
  </ul>
  <a id="menu" href="#" data-target="slide-out" class="sidenav-trigger"><i class="fa fa-bars"></i></a>
</div>


<script>
    $(document).ready(function(){
    $('.modal').modal();
  });
</script>