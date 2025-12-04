<?php      
    include('connection.php');  
    $username = $_POST['user'];  
    $password = $_POST['pass'];  
      
        //to prevent from mysqli injection  
        $username = stripcslashes($username);  
        $password = stripcslashes($password);  
        $username = mysqli_real_escape_string($con, $username);  
        $password = mysqli_real_escape_string($con, $password);  
      
        $sql = "select *from wisher where usuario = '$username' and password = '$password'";  
        $result = mysqli_query($con, $sql);  
        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);  
        $count = mysqli_num_rows($result);  
          
        if($count == 1){  
            echo "<h1><center> Login successful </center></h1>";
            require('conexion.php');

$titulo=$_POST['titulo'];
$genero=$_POST['genero'];
$duracion=$_POST['duracion'];
$clasifica=$_POST['clasi'];
$sipnosis=$_POST['sipnosis'];
$costo=$_POST['costo'];
$clasifica=$_POST['clasi'];

$archivoimg=$_FILES['foto']['tmp_name'];
$destinoimg="imag/".$_FILES['foto']['name'];
move_uploaded_file($archivoimg, $destinoimg);



$directorio="media";
$archivo=$_FILES['video']['tmp_name'];
$nombrearchivo=$_FILES['video']['name'];
move_uploaded_file($archivo, $directorio."/".$nombrearchivo);
$ruta=$directorio."/".$nombrearchivo;


$query="INSERT INTO peliculas(nombre,duracion,genero,clasificacion,sipnosis,foto,trailer,cost)
VALUES ('$titulo','$duracion','$genero','$clasifica','$sipnosis','$destinoimg','$ruta','$costo')";
$resultado=$mysqli->query($query);
  
        }  
        else{  
            echo "<h1> Login failed. Invalid username or password.</h1>";  
        }     
?>  
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Cine IDDS</title>

<link href="templatemo_style.css" rel="stylesheet" type="text/css" />

<script type="text/javascript" src="js/jquery.min.js"></script>
<link rel="stylesheet" href="css/slimbox2.css" type="text/css" media="screen" /> 
<script type="text/JavaScript" src="js/slimbox2.js"></script> 

<script language="javascript" type="text/javascript">
function clearText(field)
{
    if (field.defaultValue == field.value) field.value = '';
    else if (field.value == '') field.value = field.defaultValue;
}
</script>


</head>
<body>
<div id="templatemo_body_wrapper">
<div id="templatemo_wrapper">
	<div id="templatemo_header">
    	<div id="site_title"  ><h1><img width="150" height="100" src="imag/logo.png"/></h1></div>
        <div class="col_4 right">
        	<a href="https://www.facebook.com/templatemo"><img src="images/templatemo_facebook.png" alt="Facebook" /></a>
            <a href="#"><img src="images/templatemo_google.png" alt="Google" /></a>
            <a href="#"><img src="images/templatemo_skype.png" alt="Skype" /></a>
            <a href="#"><img src="images/templatemo_twitter.png" alt="Twitter" /></a></a><br><br>
              <p id ="title">Bievenido 
    <?php
    echo $_SESSION['name'] ;
    echo " " ;
    echo $_SESSION['apellido'];
    ?> <a href ="index.php" class = "dos">Cerrar Sesion...</a>
        </div>
    </div><p></p>
    <div id="templatemo_menu"><p></p>
    	   <ul>
            <li><a href="Ges.php">Ag.PROX ESTRE</a></li>
            <li><a href="model_pelicula.php">AGRE PELICULA</a></li>
            <li><a href="createfuncion.php">AGRE FUNCION</a></li>
            <li><a href="model_snacks.php">AGREGAR SNAKS</a></li>
   
            <li><a href="createsala.php">GESTIONAR SALA</a></li>
        </ul>
        
        
    </div>
    <div id="templatemo_middle">
    
    </div>




 <div id="templatemo_main" align="center">
    	
        
      <?php if ($resultado>0) {
echo "<h1>La pelicula introdujo en cartelera</h1>" ;
}else{
	echo "<h1>Error al subir $titulo</h1>";
}


 ?>
 <p></p>
 <a href="model_pelicula.php"><b style="color:llelow">Regresar</b></a>
 <br>
 <br>
 <br><br><br><br><br><br><br><br><br><br><br><br>
  

       
     
    </div>
    <div id="templatemo_footer">
    <div class="col_2 left">Son las decisiones las que nos hacen ser quienes somos, y siempre podemos optar por hacer lo correcto.
            <a href="#">#CineIDDS</a> |    <a href="#">Siguenos en Twitter</a> <br> 
            Copyright©  <a href="#">Cine IDDS</a>
        </div> 
    </div>
 </div>
 </div>
 </body>
 </html>

