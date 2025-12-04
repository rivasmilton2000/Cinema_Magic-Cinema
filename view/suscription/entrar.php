<?php
//      session_start();

//     if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 1){
//     header('location: ../login.php');
//   }
//TODO: Agregar validacion de roles
//include("../../controller/administrador_session.php");
include("../../conexion/conexion.php");
include("../layout/header_sesion.php");
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="robots" content="">
    <title>GoMovies</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="../../assets/images/2.png">
    <!-- Custom CSS -->
    <!-- Custom CSS -->
    <link href="../../css/style.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../css/card.css">
    <script src="https://www.paypal.com/sdk/js?client-id=AR4aVBUOSg9FV4p-vWi6kTHm-OCVMc3BpBp3V5JMh4ysci3SLuVwv642fq2vohrHF2rJ6MPHes7KEAFV&currency=USD"></script>

</head>

<body>








    <div class="page-wrapper">
        <div class="page-breadcrumb">
            <div class="row align-items-center">
                <div class="col-5">
                    <h4 class="page-title">Suscripciones</h4>
                    <div class="d-flex align-items-center">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../administrador/escritorio.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="../suscription/mostrar.php">Mostrar</a></li>
                                <li class="breadcrumb-item active" aria-current="page">suscripciones</li>
                            </ol>
                        </nav>
                    </div>
                </div>



            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <!-- Column -->
                <?php
                require '../../model/model_SusVnt.php';



                ?>
                <?php if (count($datosSus) > 0): ?>
                    <?php foreach ($datosSus as $d): ?>
                        <div class="col-lg-4 col-xlg-3 col-md-5">
                            <div class="card">
                                <div class="card-body">
                                    <center class="m-t-30"> <img src="../../assets/images/subidas/<?php echo $d['foto']; ?>"
                                            class="rounded-circle" width="150" />
                                        <h4 class="card-title m-t-10">
                                            <?php echo $d['noms']; ?>
                                        </h4>
                                        <h6 class="card-subtitle">
                                            <?php echo $d['dura']; ?>
                                        </h6>
                                    </center>
                                </div>
                                <div>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>

                <?php else: ?>
                    <p class="alert alert-warning">No hay datos</p>
                <?php endif; ?>


                <!-- Column -->
                <!-- Column -->



                <div class="col-lg-8 col-xlg-9 col-md-7">
                    <div class="card">
                        <div class="card-body">
                            <form class="form-horizontal form-material mx-2" enctype="multipart/form-data" method="POST"
                                autocomplete="off">

                                
                                

                                <div class="form-group">
                                    <label class="col-sm-12">Suscripciones</label>
                                    <div class="col-sm-12">
                                        <input type="text" disabled value="<?php echo $d['noms']; ?>"
                                            class="form-control form-control-line">
                                        <input type="hidden" value="<?php echo $d['idsus']; ?>" name="txtsus"
                                            class="form-control form-control-line">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-12">Duración</label>
                                    <div class="col-sm-12">
                                        <input type="text" disabled value="<?php echo $d['dura']; ?>"
                                            class="form-control form-control-line">


                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-12">Precio (PEN)</label>
                                    <div class="col-sm-12">
                                        <input type="text" disabled value="<?php echo $d['preci']; ?>"
                                            class="form-control form-control-line">
                                        <input type="hidden" name="txto" value="<?php echo $d['preci']; ?>">

                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-sm-12">
                                    <div id="paypal-button-container"></div>

<script>
  paypal.Buttons().render('#paypal-button-container')
</script>


                                        <a type="button" href="../suscription/suscripcion.php"
                                            class="btn btn-danger text-white">Cancelar</a>

                                    </div>
                                </div>
                            </form>

                            <div class="panel-heading" style="background-color:#2b2b2b;">

                                <h4 class="panel-title"></h4>
                                <h1 id="big_total" class="panel-title text-center text-black text-white"
                                    style="font-size:42px; color:#ffff;"> S/.
                                    <?php echo $d['preci']; ?>
                                </h1>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Column -->
            </div>

        </div>

    </div>



    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="../../js/bootstrap.bundle.min.js"></script>
    <script src="../../js/app-style-switcher.js"></script>
    <!--Wave Effects -->
    <script src="../../js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="../../js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="../../js/custom.js"></script>
    <!--This page JavaScript -->
    <!--chartis chart-->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script>
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#blah')
                        .attr('src', e.target.result);
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <?php

    if (isset($_POST['agregar'])) {
        //$username = $_POST['user_name'];// user name
        //$userjob = $_POST['user_job'];// user email
    

        $feini = $_POST['txtini'];
        $fefin = $_POST['txtfin'];
        $total = $_POST['txto'];

        $idcli = $_POST['txtcli'];
        $idsus = $_POST['txtsus'];



        if (empty($feini)) {
            $errMSG = "Please enter your inicio.";
        } else if (empty($fefin)) {
            $errMSG = "Please Enter your fin.";
        } else if (empty($total)) {
            $errMSG = "Please Enter your total.";
        } else if (empty($idcli)) {
            $errMSG = "Please Enter your customer.";
        } else if (empty($idsus)) {
            $errMSG = "Please Enter your suscription.";
        }


        if (empty($idcli)) {
            echo '
        <script type="text/javascript">
            swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
                window.location = "mostrar.php";
            });
        </script>';
        } else {
            // Validaremos primero que el document no exista
            $sqlDocument = "SELECT sus_clie.idsucli, customer.idcli, customer.nomcli, customer.apecli, customer.gener, customer.tele, customer.foto, customer.usuario, customer.correo, suscrp.idsus, suscrp.noms, suscrp.descr, sus_clie.feini, sus_clie.fefin, sus_clie.total ,sus_clie.status FROM sus_clie  INNER JOIN customer ON sus_clie.idcli = customer.idcli INNER JOIN suscrp ON sus_clie.idsus = suscrp.idsus  WHERE customer.idcli = '$idcli'";
            $datosDocument = Conexion::consultar($sqlDocument);

            if (count($datosDocument) == 0) {
                // Si $row_cnt es mayor de 0 es porque existe el registro
                if (!isset($errMSG)) {
                    $sqlInsertSus = "INSERT INTO sus_clie(idcli, idsus, feini,fefin,total,status) VALUES(". $idcli .", ". $idsus .", ". $feini .", ". $fefin .", ". $total .", '1')";
                    $insertSus = Conexion::ejecutar($sqlInsertSus);

                    if ($insertSus) {
                        echo '<script type="text/javascript">
                swal("¡Registrado!", "Agregado correctamente", "success").then(function() {
                            window.location = "mostrar.php";
                        });
                        </script>';
                    } else {
                        $errMSG = "error while inserting....";
                    }
                }
            } else {

                echo '
                    <script type="text/javascript">
                        swal("Error!", "El cliente ya cuenta con una suscripción!", "error").then(function() {
                            window.location = "mostrar.php";
                        });
                    </script>
                ';
                // if no error occured, continue ....
            }
        }
    }
    ?>
    <script src="../../js/customer.js"></script>

</body>

</html>