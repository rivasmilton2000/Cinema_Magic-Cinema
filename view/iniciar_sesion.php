<?php include("../controller/session.php"); ?>
<?php $page = 'iniciar_sesion'; include("layout/header.php"); ?>
<!DOCTYPE html>
<html lang="en">


<!DOCTYPE html>
<html lang="en">


<head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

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
                        <span class="cate">MAGIC CINEMA</span>
                        <h2 class="title">welcome</h2>
                    </div>
                    <form class="account-form" action="post" id="inicio_de_sesion">
                        <div class="form-group">
                            <label name="correo_iniciar_sesion" for="icon_prefix">Email<span>*</span></label>
                            <input name="correo_iniciar_sesion" type="email" placeholder="Enter Your Email" id="icon_prefix" class="validate" required>
                        </div>
                        <div class="form-group">
                            <label for="pass3">Password<span>*</span></label>
                            <input name="contrasena_iniciar_sesion" placeholder="Enter Your Password" minlength="6" maxlength="25" id="contrasena_iniciarsesion" type="password" class="validate" pattern="[A-Za-z0-9-]{6,25}" title="Solo numeros y letras, desde la A-Z, a-z, _, - nada de caracteres especiales." required>
                        </div>
                        <div class="form-group checkgroup">
                            <a href="#0" class="forget-pass">Forget Password</a>
                        </div>
                        <div class="form-group text-center">
                        <input type="submit" name="action" value="LOG IN 🗝️" />
                        </div>
                    </form>
                    <div class="option">
                        Don't have an account? <a href="registrate.php">sign up now</a>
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