<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Magic Cinema</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="../css/estilos.css">
	<link rel="stylesheet" href="../css/imagehover.min.css">
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<link type="text/css" rel="stylesheet" href="../css/materialize.min.css"  media="screen,projection"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<script type="text/javascript" src="../js/jquery-3.4.1.js"></script>

	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">

	<link rel="icon" href="../img/logo/icon.png" type="image/png" />
</head>
<body>

<div>
  <ul id="slide-out" class="sidenav">
    <li><div class="user-view">
      <div class="background">
        <img src="../img/inicio/andromeda.jpg">
      </div>
      <a href="#user"><img class="circle" src="../img/inicio/desconocido.jpg"></a>
      <a href="#name"><span class="white-text name">Unknow</span></a>
      <a href="#email"><span class="white-text email">Welcome to Magic Cinema</span></a>
    </div></li>
    <li><a href="../index.php"><i class="fas fa-home"></i> Home</a></li>
    <li class="<?php if($page=='peliculas'){echo 'activo';} ?>"><a href="peliculas.php"><i class="fas fa-video"></i> Movies</a></li>
    <!--<li class="<?php if($page=='contacto'){echo 'activo';} ?>"><a href="contacto.php"><i class="far fa-address-card"></i> Contacto</a></li>-->
    <li><div class="divider"></div></li>
    <li><a class="subheader">Options</a></li>
    <li class="<?php if($page=='iniciar_sesion'){echo 'activo';} ?>"><a class="waves-effect" href="iniciar_sesion.php">Log In</a></li>
    <li class="<?php if($page=='registrate'){echo 'activo';} ?>"><a class="waves-effect" href="registrate.php">Sign Up</a></li>
  </ul>
  <a id="menu" href="#" data-target="slide-out" class="sidenav-trigger"><i class="fa fa-bars"></i></a>
</div>
