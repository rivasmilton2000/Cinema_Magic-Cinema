<?php
include("../../conexion/conexion.php");
include("../layout/header_sesion.php");
?>
<?php include("../../controller/administrador_session.php"); ?>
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
    <link href="../../css/datatables.css" rel="stylesheet">


</head>

<body>

    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full"
        data-sidebar-position="absolute" data-header-position="absolute" data-boxed-layout="full">


        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row align-items-center">
                    <div class="col-5">
                        <h4 class="page-title">Suscripciones</h4>
                        <div class="d-flex align-items-center">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="../administrador/escritorio.php">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Suscripciones</li>
                                </ol>
                            </nav>
                        </div>
                    </div>

                    <div class="col-7">
                        <div class="text-end upgrade-btn">
                            <a href="nuevo.php" class="btn btn-danger text-white"><i class='mdi mdi-plus'
                                    data-toggle='tooltip' title='Add'></i></a>
                        </div>
                    </div>

                </div>
            </div>

            <div class="container-fluid">

                <div class="row row-cols-1 row-cols-md-3 text-center">
                    <?php include("../../model/model_suscription.php"); ?>
                    <?php if (count($datos) > 0): ?>
                        <?php foreach ($datos as $d): ?>
                            <div class="col mb-4">
                                <div class="card">
                                    <h4 class="card-header">
                                        <?php echo $d['noms']; ?>
                                    </h4>
                                    <div class="card-body">
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                            incididunt ut labore et dolore magna aliqua.</p>
                                        <ul class="list-unstyled">
                                            <li class="list-item"><strong>Meses:</strong>
                                                <?php echo $d['dura']; ?>
                                            </li>
                                            <li class="list-item"><strong>Calidad:</strong>
                                                <?php echo $d['descr']; ?>
                                            </li>

                                            <li><img width='150' src="../../assets/images/subidas/<?php echo $d['foto']; ?>">
                                            </li>
                                        </ul>
                                        <p class="text-primary display-4">PEN
                                            <?php echo $d['preci']; ?>
                                        </p>

                                        <a type="button" class="btn btn-block btn-primary"
                                            href="entrar.php?id=<?php echo $d['idsus']; ?>">Subscribirse</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>

                        </table>
                        <div class="alert alert-warning" style="position: relative;
    margin-left: 705px;
    margin-top: 14px;
    margin-bottom: 0px;">
                            <strong>No hay suscripciones!</strong>
                        </div>
                    <?php endif; ?>



                </div>

            </div>


            <div class="container-fluid">
                <div class="row">

                    <!-- column -->
                    <div class="col-12">
                        <div class="card">
                            <h3>SUSCRIPCIONES</h3>
                            <div class="table-responsive">

                                <?php if (count($datosSus) > 0): ?>
                                    <table class="table v-middle" id="myTable">
                                        <thead>
                                            <tr class="bg-light">
                                                <th class="border-top-0">Foto</th>
                                                <th class="border-top-0">Cliente</th>
                                                <th class="border-top-0">Suscripción</th>
                                                <th class="border-top-0">Duración</th>
                                                <th class="border-top-0">Precio</th>
                                                <th class="border-top-0">Correo</th>
                                                <th class="border-top-0">Estado</th>


                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($datosSus as $d): ?>
                                                <tr>
                                                    <td>
                                                        <img src="../../assets/images/subidas/<?php echo $d['foto'] ?>"
                                                            width='50'>
                                                    </td>
                                                    <td>
                                                        <?php echo $d['nombre'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $d['noms'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $d['dura'] ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $d['preci'] ?>
                                                    </td>
                                                    
                                                    <td>
                                                        <a href="mailto:<?php echo $d['correo'] ?>"><?php echo $d['correo'] ?></a>
                                                    </td>


                                                    <td>


                                                        <?php if ($d['status'] == 1) { ?>
                                                            <span class="label label-success">Activo</span>
                                                        <?php } else { ?>
                                                            <span class="label label-danger">Cancelado</span>
                                                        <?php } ?>

                                                    

                                                </tr>
                                            </tbody>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="alert alert-warning">No hay clientes suscriptos</p>
                                    <?php endif; ?>

                                </table>


                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <?php

                    if (isset($_POST['activar'])) {
                        $idsucli = $_POST['idcli'];
                        $sql = "SELECT login.id, login.nombre, login.correo, suscrp.idsus, suscrp.noms, suscrp.descr, suscrp.foto, suscrp.status, suscrp.preci, suscrp.dura, login.status FROM login ON login.id = login.id INNER JOIN suscrp ON login.idsus = suscrp.idsus WHERE id = :id";
                        $stmt = $connect->prepare($sql);
                        $stmt->bindParam(':idsucli', $idsucli, PDO::PARAM_INT);
                        $stmt->execute();
                        $obj = $stmt->fetchObject();

                        ?>
                        <div class="col-lg-12 col-xlg-12 col-md-7">
                            <h3>RENOVAR SUSCRIPCIONES Y COBROS</h3>
                            <div class="alert alert-danger" role="alert">
                                <strong>Al renovar la suscripción se reinicia la fecha en la cuál inicio</strong>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <form class="form-horizontal form-material mx-2" enctype="multipart/form-data"
                                        role="form" method="POST" action="<?php echo $_SERVER['PHP_SELF'] ?>">
                                        <input value="<?php echo $obj->idsucli; ?>" name="id" type="hidden">
                                        <div class="form-group">
                                            <label class="col-md-12">Cliente</label>
                                            <div class="col-md-12">
                                                <input type="text" disabled
                                                    value="<?php echo $obj->nomcli; ?>&nbsp; <?php echo $obj->apecli; ?>"
                                                    placeholder="Johnathan Doe" class="form-control form-control-line">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-sm-12">Suscripción actual</label>
                                            <input type="text" disabled value="<?php echo $obj->noms; ?>"
                                                class="form-control form-control-line">
                                            <label class="col-sm-12">Renovar suscripción</label>
                                            <div class="col-sm-12">

                                                <select name="idsus" id="suscr" required
                                                    class="form-select shadow-none form-control-line">
                                                    <option value="<?php echo $obj->idsus; ?>"><?php echo $obj->noms; ?>
                                                    </option>

                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-md-12">Precio</label>
                                            <div class="col-md-12">
                                                <select id="precio" name="total"
                                                    class="form-select shadow-none form-control-line">


                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-md-12">Fecha inicio finalizada</label>
                                            <div class="col-md-12">
                                                <input type="date" disabled value="<?php echo $obj->fefin; ?>"
                                                    class="form-control form-control-line">
                                            </div>
                                        </div>



                                        <div class="form-group">
                                            <label class="col-md-12">Fecha fin finalizada</label>
                                            <div class="col-md-12">
                                                <input type="date" disabled value="<?php echo $obj->fefin; ?>"
                                                    class="form-control form-control-line">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-md-12">Fecha inicio actualizada</label>
                                            <div class="col-md-12">
                                                <?php $fcha = date("Y-m-d"); ?>
                                                <input type="date" value="<?php echo $fcha; ?>" name="feini"
                                                    class="form-control form-control-line">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-md-12">Fecha fin actualizada</label>
                                            <div class="col-md-12">
                                                <input type="date" name="fefin" class="form-control form-control-line">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="col-sm-12">
                                                <button name="renovar" type="submit"
                                                    class="btn btn-success text-white">Pagar</button>
                                                <button onclick="location.href='mostrar.php'"
                                                    class="btn btn-danger text-white">Cancelar</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    <?php } ?>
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
                if (input.files && input.files[0]) { //Revisamos que el input tenga contenido
                    var reader = new FileReader(); //Leemos el contenido

                    reader.onload = function (e) { //Al cargar el contenido lo pasamos como atributo de la imagen de arriba
                        $('#blah').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(input.files[0]);
                }
            }

            $("#imgInp").change(function () { //Cuando el input cambie (se cargue un nuevo archivo) se va a ejecutar de nuevo el cambio de imagen y se verá reflejado.
                readURL(this);
            });
        </script>


        <script src="../../js/datatables.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function () {
                $('#myTable').DataTable();
            });
        </script>

        <?php
        if (isset($_POST['eliminar'])) {
            ////////////// Actualizar la tabla /////////
            $consulta = "UPDATE sus_clie SET status='0' WHERE idsucli = :idsucli";

            $sql = $connect->prepare($consulta);
            $sql->bindParam(':idsucli', $idsucli, PDO::PARAM_INT);
            $idsucli = trim($_POST['idsucli']);
            $sql->execute();

            if ($sql->rowCount() > 0) {
                $count = $sql->rowCount();
                echo '<script type="text/javascript">
swal("Cancelado!", "Cancelado correctamente", "success").then(function() {
            window.location = "mostrar.php";
        });
        </script>';
            } else {
                echo "<div class='content alert alert-danger'> No se pudo eliminar el registro  </div>";

                print_r($sql->errorInfo());
            }
        } // Cierra envio de guardado
        ?>
        <script type="text/javascript" src="../../js/suscr.js"></script>
        <?php

        if (isset($_POST['renovar'])) {
            ///////////// Informacion enviada por el formulario /////////////
            $idsucli = trim($_POST['idsucli']);
            $idsus = trim($_POST['idsus']);
            $feini = trim($_POST['feini']);
            $fefin = trim($_POST['fefin']);
            $total = trim($_POST['total']);


            ///////// Fin informacion enviada por el formulario /// 
        
            ////////////// Actualizar la tabla /////////
            $consulta = "UPDATE sus_clie
SET `idsus`= :idsus, `feini` = :feini, `fefin` = :fefin,`total` = :total, status='1' WHERE `idsucli` = :idsucli";
            $sql = $connect->prepare($consulta);
            $sql->bindParam(':idsus', $idsus, PDO::PARAM_STR, 25);
            $sql->bindParam(':feini', $feini, PDO::PARAM_STR, 25);
            $sql->bindParam(':fefin', $fefin, PDO::PARAM_STR, 25);
            $sql->bindParam(':total', $total, PDO::PARAM_STR, 25);
            $sql->bindParam(':idsucli', $idsucli, PDO::PARAM_INT);

            $sql->execute();

            if ($sql->rowCount() > 0) {
                $count = $sql->rowCount();
                echo '<script type="text/javascript">
swal("¡Actualizado!", "Pagado correctamente", "success").then(function() {
            window.location = "mostrar.php";
        });
        </script>';
            } else {
                echo "<div class='content alert alert-danger'> No se pudo actulizar el registro  </div>";

                print_r($sql->errorInfo());
            }
        } // Cierra envio de guardado
        ?>
</body>

</html>