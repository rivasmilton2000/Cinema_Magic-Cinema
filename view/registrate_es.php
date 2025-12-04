<?php include("../controller/session_es.php"); ?>
<?php $page = 'registrate_es'; include("layout/header.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
<script src="

https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    <link rel="stylesheet" href="assets/css/main.css">


    <title>Magic Cinema</title>


</head>

<body>

    <div class="preloader">
        <div class="preloader-inner">
            <div class="preloader-icon">
                <span></span>
                <span></span>
            </div>
        </div>
    </div>

    <section class="account-section bg_img" data-background="assets/images/account/account-bg.jpg">
        <div class="container">
            <div class="padding-top padding-bottom">
                <div class="account-area">
                    <div class="section-header-3">
                        <span class="cate">BIENVENIDO A MAGIC CINEMA</span>
                        <h2 class="title">REGÍSTRATE</h2>
                    </div>

                    
                    <form class="account-form" method="post" action="javascript:registrar()" id="registrate">
                    <div class="form-group">
        <div class="form-group">
        <label for="pass3">Nombre De Usuario<span>*</span></label>
          <input name="nombre_registrate" placeholder="Ingresa Tu Nombre De Usuario..." pattern="[A-Za-z0-9_-]{1,30}" minlength="1" maxlength="30" id="nombre_registrate" type="text" class="validate" title="Solo numeros y letras, desde la A-Z, a-z, _, - nada de caracteres especiales." required>

          <div id="error_nombre" class="red white-text"></div>
        </div>
        <div class="form-group">
        <label for="pass3">Correo Electrónico<span>*</span></label>
          <input name="correo_registrate" placeholder="Ingresa Tu Correo Electrónico..." minlength="1" maxlength="100" id="correo_registrate" type="email" class="validate" required>
          <div id="error_correo" class="red white-text"></div>
        </div>
        <div class="form-group">
        <label for="pass3">Contraseña<span>*</span></label>
          <input name="contrasena_registrate" placeholder="Ingresa Tu Contraseña..." minlength="6" maxlength="25" id="contrasena_registrate" type="password" class="validate" pattern="[A-Za-z0-9_-]{6,25}" title="Solo numeros y letras, desde la A-Z, a-z, _, - nada de caracteres especiales." required>
          <p class="blue-grey-text">La contraseña debe contener al menos seis caracteres.</p>
          <div id="error_contrasena" class="red white-text"></div>
        </div>
          <div class="form-group">
          <label for="pass3">Repetir Contraseña<span>*</span></label>
          <input name="contrasena_registrate_confirmar" placeholder="Repite Tu Contraseña..." minlength="6" maxlength="25" id="contrasena_registrate_confirmar" type="password" class="validate" pattern="[A-Za-z0-9_-]{6,25}" title="Solo numeros y letras, desde la A-Z, a-z, _, - nada de caracteres especiales." required>
          <div id="error_confirmacion" class="orange darken-4 white-text center"></div>
        </div>
      </div>
      <center>
      <div class="form-group text-center">
          <input class="form-group text-center"  type="submit" value="Registrate" name="action"></button>
          </div>
      </center>
                      
                    </form>
                    <div class="option">
                        ¿Ya tienes una cuenta? <a href="iniciar_sesion_es.php">Iniciar Sesión</a>
                    </div>
                    <div class="or"><span>O</span></div>
                    <ul class="social-icons">
                        
                        <li>
                            <a href="#0" class="active">
                                <i class="fab fa-google"></i>
                            </a>
                        </li>
                        
                    </ul>
                </div>
            </div>
        </div>
    </section>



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



</html>


<?php include("layout/footer_es.php") ?>