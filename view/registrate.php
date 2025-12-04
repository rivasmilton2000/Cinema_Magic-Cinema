<?php include("../controller/session.php"); ?>
<?php $page = 'registrate'; include("layout/header.php"); ?>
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

    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">

    <title>Boleto  - Online Ticket Booking Website HTML Template</title>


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
                        <span class="cate">WELCOME TO MAGIC CINEMA</span>
                        <h2 class="title">SIGN UP</h2>
                    </div>

                    
                    <form class="account-form" method="post" action="javascript:registrar()" id="registrate">
                    <div class="form-group">
        <div class="form-group">
        <label for="pass3">Name<span>*</span></label>
          <input name="nombre_registrate" placeholder="Enter Your Name..." pattern="[A-Za-z0-9_-]{1,30}" minlength="1" maxlength="30" id="nombre_registrate" type="text" class="validate" title="Solo numeros y letras, desde la A-Z, a-z, _, - nada de caracteres especiales." required>

          <div id="error_nombre" class="red white-text"></div>
        </div>
        <div class="form-group">
        <label for="pass3">Email<span>*</span></label>
          <input name="correo_registrate" placeholder="Enter Your Email..." minlength="1" maxlength="100" id="correo_registrate" type="email" class="validate" required>
          <div id="error_correo" class="red white-text"></div>
        </div>
        <div class="form-group">
        <label for="pass3">Password<span>*</span></label>
          <input name="contrasena_registrate" placeholder="Enter Your Password..." minlength="6" maxlength="25" id="contrasena_registrate" type="password" class="validate" pattern="[A-Za-z0-9_-]{6,25}" title="Solo numeros y letras, desde la A-Z, a-z, _, - nada de caracteres especiales." required>
          <p class="blue-grey-text">Passwords must contain at least six characters.</p>
          <div id="error_contrasena" class="red white-text"></div>
        </div>
          <div class="form-group">
          <label for="pass3">Repeat Paswword<span>*</span></label>
          <input name="contrasena_registrate_confirmar" placeholder="Repeat Your Password..." minlength="6" maxlength="25" id="contrasena_registrate_confirmar" type="password" class="validate" pattern="[A-Za-z0-9_-]{6,25}" title="Solo numeros y letras, desde la A-Z, a-z, _, - nada de caracteres especiales." required>
          <div id="error_confirmacion" class="orange darken-4 white-text center"></div>
        </div>
      </div>
      <center>
      <div class="form-group text-center">
          <input class="form-group text-center"  type="submit" value="Register" name="action"></button>
          </div>
      </center>
                      
                    </form>
                    <div class="option">
                        Already have an account? <a href="iniciar_sesion.php">Login</a>
                    </div>
                    <div class="or"><span>Or</span></div>
                    <ul class="social-icons">
                        
                        <li>
                            <a class="active">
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


<?php include("layout/footer.php") ?>