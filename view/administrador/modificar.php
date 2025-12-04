<?php

require_once("../../conexion/conexion.php");

$id = $_GET["id"];

$sql = "SELECT * FROM peliculas WHERE id =" .$id;

$datos = Conexion::consultar($sql);

foreach ($datos as $items) {
}

?>

<?php
include("../../controller/administrador_session.php");
include("../../model/model_administrar.php");
include("../layout/header_sesion_admin.php");
?>

<br>
<div class="container">
	<h2 class="white-text center">Modify Movies</h2>
	<br>
  <div class="row white">
    <br>
    <form class="col s12" method="post" action="../../model/model_modificar.php?id=<?=$items['id'];?>" enctype="multipart/form-data" id="add_pelicula">
      <div class="row">
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">title</i>
          <input id="nombre_add" name="nombre_add" type="text" class="validate" value="<?php echo $items['nombre']; ?>" required="">
          <label for="nombre_add">Tittle:</label>
        </div>
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">live_tv</i>
          <input id="genero_add" name="genero_add" type="text" class="validate" value="<?php echo $items['genero'];?>" required="">
          <label for="genero_add">Gender:</label>
        </div>
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">access_time</i>
          <input id="duracion_add" name="duracion_add" type="text" class="validate" value="<?php echo $items['duracion'];?>" required="">
          <label for="duracion_add">Duration:</label>
        </div>
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">attach_money</i>
          <input id="cost_add" name="cost_add" type="text" class="validate" value="<?php echo $items['cost'];?>" required="">
          <label for="cost_add">Cost:</label>
        </div>
		<div class="input-field col s12 l12">
          <i class="material-icons prefix">info</i>
          <input id="descripcion_add" name="descripcion_add" type="text" class="validate" value="<?php echo $items['descripcion'];?>" required=""></input>
          <label for="descripcion_add">Description:</label>
        </div>
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">insert_link</i>
          <input id="trailer_add" name="trailer_add" type="text" class="validate" value="<?php echo $items['trailer'];?>" required=""></input>
          <label for="trailer_add">Link Trailer:</label>
        </div>
         <div class="input-field col s12 l12">
          <i class="material-icons prefix">theaters</i>
          <input id="link_add" name="link_add" type="text" class="validate" value="<?php echo $items['link_pelicula'];?>" required=""></input>
          <label for="link_add">Link Trailer 2:</label>
        </div>
      </div>
      <br>
       	<center><button class="btn waves-effect waves-light green darken-1 btn-large" type="submit" onclick="mostrarAlerta(event)" name="action">Update
    		<i class="material-icons right">send</i>
  		</button></center>
		<br><br>
    </form>
  </div>
</div>
<script>
function mostrarAlerta(event) {
  event.preventDefault();

  // Obtener los valores iniciales de los campos
  var nombreInicial = "<?= $items['nombre']; ?>";
  var generoInicial = "<?= $items['genero']; ?>";
  var durationInicial = "<?= $items['duracion']; ?>";
  var costInicial = "<?= $items['cost']; ?>";
  var descripcionInicial = "<?= $items['descripcion']; ?>";
  var trailerInicial = "<?= $items['trailer']; ?>";
  var linkInicial = "<?= $items['link_pelicula']; ?>";

  // Obtener los valores actuales de los campos
  var nombreActual = $('#nombre_add').val();
  var generoActual = $('#genero_add').val();
  var durationActual = $('#duracion_add').val();
  var costActual = $('#cost_add').val();
  var descripcionActual = $('#descripcion_add').val();
  var trailerActual = $('#trailer_add').val();
  var linkActual = $('#link_add').val();

  // Verificar si no se ha editado ningún campo
  if (
    nombreInicial === nombreActual &&
    generoInicial === generoActual &&
    durationInicial === durationActual &&
    costInicial === costActual &&
    descripcionInicial === descripcionActual &&
    trailerInicial === trailerActual &&
    linkInicial === linkActual
  ) {
    Swal.fire('No changes have been made! Please try again', '', 'info');
    return;
  }

  Swal.fire({
    title: 'Do you want to save the changes?',
    showDenyButton: true,
    showCancelButton: true,
    confirmButtonText: 'Save',
    denyButtonText: `Do not save`,
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: '../../model/model_modificar.php?id=<?= $items['id']; ?>',
        type: 'POST',
        data: $('#add_pelicula').serialize(),
        success: function(response) {
          if (response === 'success') {
            Swal.fire({
              title: 'Error saving changes',  
              text: 'There was an error updating the data.',
              icon: 'error'
            }).then(() => {
              setTimeout(function() {
                location.href = '../../view/administrador/administrar.php';
              }, 3000);
            });
          } else {
            Swal.fire({
              title: 'Successfully saved!',
              text: 'The change has been applied correctly!',
              icon: 'success'
            });
          }
        },
        error: function(xhr, status, error) {
          Swal.fire({
            title: 'Error saving changes',
            text: 'There was an error on the server when trying to save the changes.',
            icon: 'error'
          });
        }
      });
    } else if (result.isDenied) {
      Swal.fire('Changes were not saved', '', 'info');
    }
  });
}
</script>
<?php
include("layout/bottom_floating.php");
include("../layout/footer_sesion.php");
?>