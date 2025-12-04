 <?php 
 require '../../config/Conexion.php';
 echo '<option value="0">Seleccione el género</option>';
 $stmt = $connect->prepare('SELECT * FROM gender');

  $stmt->execute();


  while($row=$stmt->fetch(PDO::FETCH_ASSOC))
        {
            extract($row);
            ?>
            <option value="<?php echo $idge; ?>"><?php echo $nomge; ?></option>

            <?php
        }

  ?>
