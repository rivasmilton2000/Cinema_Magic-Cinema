<?php
     session_start();
    
    if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 1){
    header('location: ../login.php');
  }
?>
<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords"
        content="">
    <meta name="description"
        content="">
    <meta name="robots" content="">
    <title>GoMovies</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="../../assets/images/2.png">
    <!-- Custom CSS -->
    <!-- Custom CSS -->
    <link href="../../css/style.min.css" rel="stylesheet">
    <link href="../../css/datatables.css" rel="stylesheet">
    <link rel="stylesheet" href="../../css/card.css">
    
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
       
        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin5">
                    <!-- ============================================================== -->
                    <!-- Logo -->
                    <!-- ============================================================== -->
                    <a class="navbar-brand" href="../administrador/escritorio.php">
                        <!-- Logo icon -->
                        <b class="logo-icon">
                            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                            <!-- Dark Logo icon -->
                            <img src="../../assets/images/dddd.png" alt="homepage" class="dark-logo" />
                            <!-- Light Logo icon -->
                            <img src="../../assets/images/dddd.png" alt="homepage" class="light-logo" />
                        </b>
                        <!--End Logo icon -->
                        <!-- Logo text -->
                        <span class="logo-text">
                            <!-- dark Logo text -->
                            <img src="../../assets/images/logo-text.png" alt="homepage" class="dark-logo" />
                            <!-- Light Logo text -->
                            <img src="../../assets/images/logo-text.png" class="light-logo" alt="homepage" />
                        </span>
                    </a>
                   
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i
                            class="ti-menu ti-close"></i></a>
                </div>
                
                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
                   
                    <ul class="navbar-nav float-start me-auto">
                       
                        <li class="nav-item search-box"> <a class="nav-link waves-effect waves-dark"
                                href="javascript:void(0)"><i class="ti-search"></i></a>
                            <form class="app-search position-absolute">
                                <input type="text" class="form-control" placeholder="Search &amp; enter"> <a
                                    class="srh-btn"><i class="ti-close"></i></a>
                            </form>
                        </li>
                    </ul>
                   
                    <ul class="navbar-nav float-end">
                      
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="../../assets/images/mujer.png" alt="user" class="rounded-circle" width="31">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end user-dd animated" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="../profile/mostrar.php"><i class="ti-user m-r-5 m-l-5"></i>
                                    My Profile</a>
                                <a class="dropdown-item" href="../pages-logout.php"><i class="ti-power-off m-r-5 m-l-5"></i>
                                    Salir</a>
                               
                            </ul>
                        </li>
                        <!-- ============================================================== -->
                        <!-- User profile and search -->
                        <!-- ============================================================== -->
                    </ul>
                </div>
            </nav>
        </header>
        
        <aside class="left-sidebar" data-sidebarbg="skin6">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <!-- User Profile-->
                        <li>
                            <!-- User Profile-->
                            <div class="user-profile d-flex no-block dropdown m-t-20">
                                <div class="user-pic"><img src="../../assets/images/mujer.png" alt="users"
                                        class="rounded-circle" width="40" /></div>
                                <div class="user-content hide-menu m-l-10">
                                    <a href="#" class="" id="Userdd" role="button"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <h5 class="m-b-0 user-name font-medium"><?php echo $_SESSION['nombre']; ?> <i
                                                class="fa fa-angle-down"></i></h5>
                                        <span class="op-5 user-email"><?php echo $_SESSION['correo']; ?></span>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="Userdd">
                                        <a class="dropdown-item" href="../profile/mostrar.php"><i
                                                class="ti-user m-r-5 m-l-5"></i> My Profile</a>
                                       
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="../pages-logout.php"><i
                                                class="fa fa-power-off m-r-5 m-l-5"></i> Salir</a>
                                    </div>
                                </div>
                            </div>
                            <!-- End User Profile-->
                        </li>
                        
                        <!-- User Profile-->
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="../administrador/escritorio.php" aria-expanded="false"><i class="mdi mdi-view-dashboard"></i><span
                                    class="hide-menu">Dashboard</span></a></li>
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="../gender/mostrar.php" aria-expanded="false"><i
                                    class="mdi mdi-account-network"></i><span class="hide-menu">Géneros</span></a></li>
                      
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="../actor/mostrar.php" aria-expanded="false"><i class="mdi mdi-face"></i><span
                                    class="hide-menu">Actores</span></a></li>
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="../movie/mostrar.php" aria-expanded="false"><i class="mdi mdi-movie"></i><span
                                    class="hide-menu">Peliculas</span></a></li>

                                 

                                    <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="../suscription/mostrar.php" aria-expanded="false"><i class="mdi mdi-cube"></i><span
                                    class="hide-menu">Suscripciones</span></a></li>

                                     <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="../customers/mostrar.php" aria-expanded="false"><i class="mdi mdi-account"></i><span
                                    class="hide-menu">Clientes</span></a></li>

                                     <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="../config/mostrar.php" aria-expanded="false"><i class="mdi mdi-settings"></i><span
                                    class="hide-menu">Configuraciones</span></a></li>
                        
                    </ul>

                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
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
                                    <li class="breadcrumb-item active" aria-current="page">View suscripciones</li>
                                </ol>
                            </nav>
                        </div>
                    </div>

                    
                    
                </div>
            </div>
            
            <div class="container-fluid">
                 <div class="row">

                    <!-- column -->
                    <div class="col-12">
                        <div class="card">
                            <div class="table-responsive">
                                <?php 
 require '../../config/Conexion.php';
 $sentencia = $connect->prepare("SELECT sus_clie.idsucli, customer.idcli, customer.nomcli, customer.apecli, customer.gener, customer.tele,  customer.usuario, customer.correo, suscrp.idsus, suscrp.noms, suscrp.descr, suscrp.foto, suscrp.status, suscrp.preci, suscrp.dura, sus_clie.status FROM sus_clie INNER JOIN customer ON sus_clie.idcli = customer.idcli INNER JOIN suscrp ON sus_clie.idsus = suscrp.idsus ORDER BY sus_clie.idsucli DESC;");
 $sentencia->execute();

$data =  array();
if($sentencia){
  while($r = $sentencia->fetchObject()){
    $data[] = $r;
  }
}
    ?> 
    <?php if(count($data)>0):?>
                                <table class="table v-middle" id="myTable">
                                    <thead>
                                        <tr class="bg-light">
                                            <th class="border-top-0">Foto</th>
                                            <th class="border-top-0">Cliente</th>
                                            <th class="border-top-0">Suscripción</th>
                                            <th class="border-top-0">Duración</th>
                                            <th class="border-top-0">Inicio</th>
                                            <th class="border-top-0">Fin</th>
                                            <th class="border-top-0">Estado</th>
                                            <th class="border-top-0">Actualizar</th>
                                            <th class="border-top-0">Eliminar</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($data as $d):?>
                                       <tr>
                                            <td>
                                               <img src="../../assets/images/subidas/<?php echo $d->foto ?>" width='90'>
                                            </td>
                                            <td><?php echo $d->nomcli ?>&nbsp;<?php echo $d->apecli ?></td>
                                            <td><?php echo $d->noms ?></td>
                                            <td><?php echo $d->dura ?></td>
                                            <td><?php echo $d->feini ?></td>
                                            <td><?php echo $d->fefin ?></td>
                                            
                                            <td>
                       

                        <?php if($d->status==1)  { ?> 
        <span class="label label-success">Activo</span>
    <?php  }   else {?> 
        <span class="label label-danger">No activo</span>
        <?php  } ?>  
                            
                    </td>
                                            <td>
<form method='POST' action='<?php $_SERVER['PHP_SELF'] ?>'>
<input type='hidden' name='idsucli' value="<?php echo  $d->idsucli; ?>">
<button name='editar' class='btn btn-warning text-white'><i class='mdi mdi-alert-circle' data-toggle='tooltip' title='Edit'></i></button>
</form>
                   
               </td>

               <td>
<form  onsubmit="return confirm('Realmente desea eliminar el registro?');" method='POST' action='<?php $_SERVER['PHP_SELF'] ?>'>
<input type='hidden' name='idsucli' value="<?php echo  $d->idsucli; ?>">
<button name='eliminar' class='btn btn-danger text-white' ><i class='mdi mdi-close-circle'  title='Delete'></i></button>
</form>
               </td>
                                            
                                        </tr>
                                    </tbody>
                                     <?php endforeach; ?>
  <?php else:?>
      <p class="alert alert-warning">No hay datos</p>
    <?php endif; ?>
     
    </table>
     
                               
                            </div>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="text-end upgrade-btn">
                            <a href="href="entrar.php?id=<?php echo  $d->idsus; ?>"" class="btn btn-danger text-white"
                            ><i class='mdi mdi-plus' data-toggle='tooltip' title='Add'></i></a>
                        </div>
                    </div>
                </div>

                 <div class="row">
                   <?php 

if (isset($_POST['editar'])){
$idge = $_POST['idge'];
$sql= "SELECT * FROM gender WHERE idge = :idge"; 
$stmt = $connect->prepare($sql);
$stmt->bindParam(':idge', $idge, PDO::PARAM_INT); 
$stmt->execute();
$obj = $stmt->fetchObject();
 
?>
                    <div class="col-lg-12 col-xlg-12 col-md-7">
                        <div class="card">
                            <div class="card-body">
                                <form class="form-horizontal form-material mx-2" enctype="multipart/form-data" role="form" method="POST" action="<?php echo $_SERVER['PHP_SELF'] ?>">
                                    <input value="<?php echo $obj->idge;?>" name="idge" type="hidden">
                                    <div class="form-group">
                                        <label class="col-md-12">Nombre</label>
                                        <div class="col-md-12">
                                            <input type="text" name="nomge" value="<?php echo $obj->nomge;?>" placeholder="Johnathan Doe"
                                                class="form-control form-control-line">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="col-md-12">Descripción</label>
                                        <div class="col-md-12">
                                            <textarea name="descp"  value="<?php echo $obj->descp;?>" rows="5" class="form-control form-control-line"><?php echo $obj->descp;?></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group" style="display:none;">
                                        <label class="col-sm-12">Foto</label>
                                        

                                        <div class="col-12 col-md-9" >
                        <img src="../../assets/images/subidas/<?php echo $obj->foto;?>" value="<?php echo $obj->foto;?>" width="190px" height="200px"><p style="margin-left:60px;">Antigua</p>

            <input type="file" class="form-control" value="<?php echo $obj->foto;?>" name="foto"  id="imgInp" maxlength="256" placeholder="Imagen">
            <input type="text" class="form-control" value="<?php echo $obj->foto;?>" name="foto" id="imagenactual">
            <img src="../../assets/images/noimage.png" width="150px" height="120px" id="blah">
                        <br />
                        
                        
                        </div>
                                    </div>

                                    
                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <button name="actualizar" type="submit"  class="btn btn-success text-white">Actualizar</button>
                                            <button onclick="location.href='mostrar.php'" class="btn btn-danger text-white">Cancelar</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php }?>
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
    
    reader.onload = function(e) { //Al cargar el contenido lo pasamos como atributo de la imagen de arriba
      $('#blah').attr('src', e.target.result);
    }
    
    reader.readAsDataURL(input.files[0]);
  }
}

$("#imgInp").change(function() { //Cuando el input cambie (se cargue un nuevo archivo) se va a ejecutar de nuevo el cambio de imagen y se verá reflejado.
  readURL(this);
});
  </script>

 

<?php  
if(isset($_POST['eliminar'])){
////////////// Actualizar la tabla /////////
$consulta = "DELETE FROM `gender` WHERE `idge`=:idge";
$sql = $connect-> prepare($consulta);
$sql -> bindParam(':idge', $idge, PDO::PARAM_INT);
$idge=trim($_POST['idge']);
$sql->execute();

if($sql->rowCount() > 0)
{
$count = $sql -> rowCount();
echo '<script type="text/javascript">
swal("¡Eliminado!", "Eliminado correctamente", "success").then(function() {
            window.location = "mostrar.php";
        });
        </script>';
}
else{
    echo "<div class='content alert alert-danger'> No se pudo eliminar el registro  </div>";

print_r($sql->errorInfo()); 
}
}// Cierra envio de guardado
?>

<?php
    
if(isset($_POST['actualizar'])){
///////////// Informacion enviada por el formulario /////////////
$idge=trim($_POST['idge']);    
$nomge=trim($_POST['nomge']);
$descp=trim($_POST['descp']);

//$foto=$_FILES['foto']['name'];

///////// Fin informacion enviada por el formulario /// 

////////////// Actualizar la tabla /////////
$consulta = "UPDATE gender
SET nomge= :nomge, descp = :descp WHERE idge = :idge";

$sql = $connect->prepare($consulta);
$sql->bindParam(':nomge',$nomge,PDO::PARAM_STR, 25);
$sql->bindParam(':descp',$descp,PDO::PARAM_STR, 25);

$sql->bindParam(':idge',$idge,PDO::PARAM_INT);

$sql->execute();

// Cargando el fichero en la carpeta "subidas"
//$foto = $_FILES['foto'];
//move_uploaded_file($foto['tmp_name'], "../../assets/images/subidas/".$foto['name']);
if($sql->rowCount() > 0)
{

$count = $sql -> rowCount();
echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
            window.location = "mostrar.php";
        });
        </script>';
}
else{
    echo "<div class='content alert alert-danger'> No se pudo actulizar el registro  </div>";

print_r($sql->errorInfo()); 
}

}// Cierra envio de guardado
?>
<script src="../../js/datatables.min.js"></script>
<script type="text/javascript">
    $(document).ready( function () {
    $('#myTable').DataTable();
} );
</script>
    
</body>

</html>