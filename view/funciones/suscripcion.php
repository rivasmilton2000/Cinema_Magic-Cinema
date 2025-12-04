 <?php 
 require '../../config/Conexion.php';
 echo '<option value="0">Selecciona la suscripción</option>';
 $stmt = $connect->prepare('SELECT * FROM suscrp');

  $stmt->execute();


  while($row=$stmt->fetch(PDO::FETCH_ASSOC))
        {
            extract($row);
            ?>
            <option value="<?php echo $idsus; ?>"><?php echo $noms; ?></option>

            <?php
        }

  ?>
