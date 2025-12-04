 <?php 
 require '../../conexion/conexion.php';
 echo '<option value="0">Selecciona el cliente</option>';
 $sql = "SELECT * FROM customer";
 $datos = Conexion::consultar($sql);
 
 if(count($datos)>0){
    foreach($datos as $d){
        ?>
        <option value="<?php echo $d['idcli']; ?>"><?php echo $d['nomcli']; ?>&nbsp; <?php echo $d['apecli']; ?></option>

        <?php 
    }
 }
  ?>
