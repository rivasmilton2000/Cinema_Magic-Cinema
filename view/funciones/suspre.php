  
  <?php 
  require '../../config/Conexion.php'; 
  $el_continente = $_POST['continente'];
  $stmt = $connect->query("SELECT * FROM suscrp WHERE idsus = $el_continente");



  while($row=$stmt->fetch(PDO::FETCH_ASSOC))
{

  echo '<option value="' . $row['preci']. '">' . $row['preci'] . '</option>' . "\n";
}

   ?>

  