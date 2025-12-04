<?php


$nombre = $_POST['nombre'];
$capa = $_POST['capa'];
$tipo = $_POST['tipo'];

$host = 'localhost';
$port = '5432';
$dbname = 'cine_je';
$user = 'postgres';
$password = 'info2023';

$dsn = "pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password";

try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Error de conexión: ' . $e->getMessage();
    exit();
}

$query = "INSERT INTO salas(nombre, capasidad, tipo)
          VALUES (?, ?, ?)";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute([$nombre, $capa, $tipo]);

    if ($stmt->rowCount() > 0) {
        echo "<h1>Cine Room $nombre created</h1>";
    } else {
        echo "<h1>Error to create $nombre</h1>";
    }
} catch (PDOException $e) {
    echo 'Error en la consulta: ' . $e->getMessage();
    exit();
}

?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Magic Cinema</title>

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
        <div id="site_title"><h1><img width="150" height="100" src="imag/logo.png"/></h1></div>
        <div class="col_4 right">
            
        </div>
    </div><p></p>
    <div id="templatemo_menu"><p></p>
           <ul>
            
   
        </ul>
        
        
    </div>
    <div id="templatemo_middle">
    
    </div>




 <div id="templatemo_main" align="center">
        
 
<table id="table">
    <tr><td>
<center>
<?php if ($stmt->rowCount() > 0) {
echo "<h1>Cine Room $nombre created</h1>" ;
}else{
    echo "<h1>Error to create $nombre</h1>";
}


?>
<p></p>
<a href="createsala.php"><b style="color:orange">Back</b></a>


</center>

</td></tr>
</table>
<br>
<br>
<br><br><br><br><br><br><br><br><br><br><br><br>
  

       
     
    </div>
   
</div>
</div>
</body>
</html>
