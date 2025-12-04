 <?php 
 require '../../config/Conexion.php';
 echo '<option value="0">Seleccione el actor</option>';
 $stmt = $connect->prepare('SELECT * FROM actor');

  $stmt->execute();


  while($row=$stmt->fetch(PDO::FETCH_ASSOC))
        {
            extract($row);
            ?>
            <option value="<?php echo $idact; ?>"><?php echo $nomact; ?>&nbsp; <?php echo $apedoc; ?></option>

            <?php
        }

  ?>
