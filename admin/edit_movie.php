<?php
  $host = 'localhost';
  $port = '5432';
  $user = 'postgres';
  $password = 'info2023';
  $database = 'cine_je';
  
  $pgsql_conn = pg_connect("host=$host port=$port dbname=$database user=$user password=$password");
  if (!$pgsql_conn) {
      die("Error al conectarse con la base de datos: " . pg_last_error());
  }
  $upload_dir = '../img/peliculas/';
  $upload_dir2 = '../img/imagen_bg/';

  if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "select * from peliculas where id=".$id;
    $result = pg_query($pgsql_conn, $sql);
    if (pg_num_rows($result) > 0) {
      $items = pg_fetch_assoc($result);
    }else {
      $errorMsg = 'Could not Find Any Record';
    }
  }

  if(isset($_POST['Submit'])){
        $nombre = $_POST['nombre'];
        $genero = $_POST['genero'];
        $descripcion = $_POST['descripcion'];
        $trailer = $_POST['trailer'];
        $link_pelicula = $_POST['link_pelicula'];
        $cost = $_POST['cost'];
        $duracion = $_POST['duracion'];

		// $imgName = $_FILES['imagen']['name'];
		// $imgTmp = $_FILES['imagen']['tmp_name'];
		// $imgSize = $_FILES['imagen']['size'];

        // $imgName2 = $_FILES['imagen_bg']['name2'];
		// $imgTmp2 = $_FILES['imagen_bg']['tmp_name2'];
		// $imgSize2 = $_FILES['imagen_bg']['size2'];

		// if($imgName){

		// 	$imgExt = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));
        //     $imgExt2 = strtolower(pathinfo($imgName2, PATHINFO_EXTENSION));

		// 	$allowExt  = array('jpeg', 'jpg', 'png', 'gif');
        //     $allowExt2  = array('jpeg', 'jpg', 'png', 'gif');

		// 	$userPic = time().'_'.rand(1000,9999).'.'.$imgExt;
        //     $userPic2 = time().'_'.rand(1000,9999).'.'.$imgExt2;

		// 	if(in_array($imgExt, $imgExt2, $allowExt, $allowExt2)){

		// 		if($imgSize < 5000000){
		// 			unlink($upload_dir.$items['imagen']);
        //             unlink($upload_dir2.$items['imagen_bg']);
		// 			move_uploaded_file($imgTmp,$imgTmp2,$upload_dir.$userPic, $upload_dir2.$userPic2);
		// 		}else{
		// 			$errorMsg = 'Image too large';
		// 		}
		// 	}else{
		// 		$errorMsg = 'Please select a valid image';
		// 	}
		// }else{

		// 	$userPic = $items['imagen'];
        //     $userPic2 = $items['imagen_bg'];
		// }

		if(!isset($errorMsg)){
			$sql = "update peliculas
									set nombre = '".$nombre."',
                                    genero = '".$genero."',
                                    descripcion = '".$descripcion."',
                                    trailer = '".$trailer."',
                                    link_pelicula = '".$link_pelicula."',
                                    cost = '".$cost."',
                                    duracion = '".$duracion."'
					where id=".$id;
			$result = pg_query($pgsql_conn, $sql);
			if($result){
				$successMsg = 'New record updated successfully';
				header('Location:index.php');
			}else{
			}
		}

	}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Magic Cinema - Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3">Magic Cinema</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
               
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="../conexion/cerrar_sesion.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Modules</div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                                Users
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="users.php">View Table</a>
                                </nav>
                            </div>

                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-video"></i></div>
                                Movies
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="add_movie.php">Add Movie</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="comments.php">Table Comments</a>
                                </nav>
                            </div>

                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-clapperboard"></i></div>
                                Cinema
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="functions.php">Table Functions</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="add_movie_function.php">Add Movie Function</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="rooms.php">Table Cinema Rooms</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="add_room.php">Add Cinema Room</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="purchases_tk.php">Table Purchases</a>
                                </nav>
                            </div>
                            

                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-cart-shopping"></i></div>
                                Shopping Cart
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="products.php">Table Products</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="add_product.php">Add Product</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="categories.php">Table Categories</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="add_category.php">Add Category</a>
                                </nav>
                            </div>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="purchases_sc.php">Table Purchases</a>
                                </nav>
                            </div>
                           
                            <div class=""></div>
                            <a class="nav-link" href="../view/administrador/peliculas_session.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                                Home
                            </a>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Start Bootstrap
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Edit Movie</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a>Dashboard</a></li>
                            <li class="breadcrumb-item"><a>Movies</a></li>
                            <li class="breadcrumb-item active">Edit Movie</li>
                        </ol>

                        <div class="card">
                            <div class="card-header">
                                <h4>Edit Movie</h4>
                        </div>
                        <div class="card-body">
                            <form action="" method="POST" enctype="multipart/form-data" autocomplete="off">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="nombre">Movie:</label>
                                        <input id="nombre" name="nombre" type="text" class="form-control" value="<?php echo $items['nombre']; ?>" required="" readonly>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="genero">Genre:</label>
                                        <input id="genero" name="genero" type="text" class="form-control" value="<?php echo $items['genero'];?>" required="">                         
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="duracion">Duration:</label>
                                        <input id="duracion" name="duracion" type="text" class="form-control" value="<?php echo $items['duracion'];?>" required="">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="cost">Price:</label>
                                        <input id="cost" name="cost" type="text" class="form-control" value="<?php echo $items['cost'];?>" required="">
                                    </div>
		                            <div class="col-md-12 mb-3">
                                        <label for="descripcion">Synopsis:</label>
                                        <input id="descripcion" name="descripcion" type="text" class="form-control" value="<?php echo $items['descripcion'];?>" required=""></input>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="trailer">Link 1:</label>
                                        <input id="trailer" name="trailer" type="text" class="form-control" value="<?php echo $items['trailer'];?>" required=""></input>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="link_pelicula">Link Trailer 2:</label>
                                        <input id="link_pelicula" name="link_pelicula" type="text" class="form-control" value="<?php echo $items['link_pelicula'];?>" required=""></input>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                            <label for="imagen">Poster</label>
                                                
                                            <img src="<?php echo $upload_dir.$items['imagen'] ?>" width="100">
                                            
                                        </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="imagen_bg">Background</label>
                                            
                                        <img src="<?php echo $upload_dir2.$items['imagen_bg'] ?>" width="100">    
                                    </div> 
                                    <div class="col-md-12 mb-3">
                                        <button type="submit" class="btn btn-success" name="Submit">UPDATE</button>
                                    </div>
                                </div>
                            </form>   
                            </div>
                        </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>
</html>

