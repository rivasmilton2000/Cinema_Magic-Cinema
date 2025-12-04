<?php include("../../controller/usuario_session.php"); ?>
<?php include("../../conexion/conexion.php"); ?>
<?php include("../layout/header_sesion.php"); ?>


<?php 

if (isset($_GET['pelicula'])) {
   	
   	include("../../model/model_pelicula_consulta.php");

foreach($datos as $items){ ?>

	    <div id="imagen_bg" class="parallax-container">
	    	<div class="texto center">
          <h3 class="white-text truncate"><?=$items['nombre_2']?></h3>
	    		<br>
          <p class="white-text"><?= "<b>Duracion de la pelicula: </b>" .$items['duracion']?> minutos</p>
    			<p hidden class="white-text"><?= "<b>Genero: </b>" .$items['genero']; ?></p>
          <p class="white-text"><?= "<b>Genero: </b>" .$items['genero_2']; ?></p>
          		<h5 class="white-text">Trailer</h5>
      			<iframe width="350" height="230" src="https://www.youtube.com/embed/<?= $items['trailer']?>" frameborder="0" allowfullscreen></iframe>
    			<br>
	    	</div>
	    	<div class="parallax"><img src="../../img/imagen_bg/<?=$items['imagen_bg']?>" alt=""></div>
	    </div>
	    
        <div class="row" style="padding: 10px;">
        <div class="col s12 l8">
        <h4 class="white-text">Sinopsis</h4>
		<p hidden class="white-text"><?= $items['descripcion']; ?></p>
    <p class="white-text"><?= $items['descripcion_2']; ?></p>
      	<br>
      	<div class="video-container">
      	<iframe width="853" height="480" src="https://www.youtube.com/embed/<?= $items['trailer'] ?>" frameborder="0" allowfullscreen></iframe>
      	</div>
      	<br>
      	<h5 class="orange-text">Comentarios</h5>
		<div class="divider orange"></div>

    <?php
      if (isset($_GET['pelicula'])) {

		include("../../model/model_agregar_comentario.php");

      echo "<div class='grey lighten-5'>";
      
      foreach($datos as $items2){ ?>
    
      <ul class="collection">
        <li class="collection-item avatar">
          <img src="../../img/inicio/desconocido.jpg" alt="" class="circle">
          <span class="title blue-text"><?=$items2['nombre'];?> - <i class="black-text" style="font-size: 13px;">Publicado desde: <?=$items2['fecha'];?></i></span>
          <p>- <?=$items2['comentario'];?></p>
        </li>
      </ul>
     
      <?php } echo "</div>"; } else{echo "<h2 class='white-text'>Sin comentarios!</h2>";}?>


<form action="../../controller/guardar_comentario.php" method="post">
    <div class="form-group">
      <input type="hidden" name="pelicula_id" value="<?=$_GET['pelicula'];?>">
       <div class="input-field col s12">
          <textarea id="textarea1" placeholder="Agregar comentario" name="comentario" class="materialize-textarea white-text" required=""></textarea>
        </div>
    </div>
    <br>
    <center>
    <input type="submit" class="btn orange darken-4" value="SUBIR" name="">
    <script type="text/javascript">
  $(document).ready(function() {
    $('form').submit(function(event) {
      event.preventDefault(); // Evitar que el formulario se envíe de forma predeterminada
      
      var comment = $('textarea[name="comentario"]').val();
      var regex = /^[a-zA-Z0-9 ,áéíóúñ().!?]+$/;
      if (!regex.test(comment)) {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'El comentario no puede contener simbolos extraños',
          showConfirmButton: false,
          timer: 1500 // Cerrar automáticamente después de 1.5 segundos
          window.location.reload();
        });
        return false;
      }
      var words = comment.split(" ");
      if (words.length > 150) {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'El comentario no puede exceder 150 palabras',
          showConfirmButton: false,
          timer: 1500 // Cerrar automáticamente después de 1.5 segundos
          window.location.reload();
        });
        return false;
      }
      // Simulación de un comentario agregado exitosamente
      Swal.fire({
        icon: 'success',
        title: 'Comentario añadido correctamente!',
        showConfirmButton: false,
        timer: 1500 // Cerrar automáticamente después de 1.5 segundos
      }).then(function() {
        // Enviar el formulario después de mostrar la alerta
        $('form')[0].submit();
      });
    });
  });
</script>
    </center>
  </form>
  <br>
        </div>

        <td  width="150"align="top">
         <input type="hidden" name="id" value="<?php echo $id;?>"/>
        </td>
  <td >  
           <input type="hidden" name="titulo" value="<?php echo $row['nombre'];?>" size="33"/>                     
</td>

		<br>
        <div class="col s12 l4 center">

<a type='button' class="btn blue  darken-4" value='Back' href="peliculas_session_es.php">REGRESAR</a>
<br>
<br>
<img width="250" class="responsive-img" src="../../img/peliculas/<?= $items['imagen'] ?>" alt="">
<br>
<a class="btn green darken-4" href="../../view2/horario_es.php?id=<?= $items['id']; ?>&titulo=<?= $items['nombre']; ?>">COMPRAR ENTRADAS</a>
</div>
    
        </div>

<?php } }else{ ?>
	<br>
  <h1 class="white-text center">No hay nada!</h1>
<?php } ?>

<script type="text/javascript">
//parallax
$(document).ready(function(){
    $('.parallax').parallax();
  });
</script>

<?php include("../layout/footer_sesion_es.php"); ?>