<?php

require_once("../../conexion/conexion.php");

$id = $_GET["id"];

$sql = "SELECT * FROM login WHERE id =" .$id;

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
	<h2 class="white-text center">Modify Users</h2>
	<br>
  <div class="row white">
    <br>
    <form class="col s12" method="post" action="../../model/model_modificar_usuario.php?id=<?=$items['id'];?>" enctype="multipart/form-data" id="add_pelicula">
      <div class="row">
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">account_circle</i>
          <input id="nombre_user" name="nombre_user" type="text" class="validate" value="<?php echo $items['nombre']; ?>" required="">
          <label for="nombre_user">User:</label>
        </div>
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">contact_mail</i>
          <input id="correo_user" name="correo_user" type="text" class="validate" value="<?php echo $items['correo'];?>" required="">
          <label for="correo_user">Mail:</label>
        </div>
          <div class="input-field col s12">
            <select name="tipo_usuario">
              <option value="user" selected>User</option>
              <option value="admin">Admin</option>
            </select>
            <label>Type of User</label>
          </div>
      </div>
      <br>
       	<center><button class="btn waves-effect waves-light green darken-1 btn-large"  type="submit" onclick="actualizarUsuario(event)" name="action">Update
    		<i class="material-icons right">send</i>
  		</button></center>
		<br><br>
    </form>
  </div>
</div>
<script>
  function actualizarUsuario(event) {
  event.preventDefault();

  // Obtener los valores iniciales de los campos
  var nombreInicial = "<?php echo  $items['nombre']; ?>";
  var correoInicial = "<?php  echo $items['correo']; ?>";
  var tipo_usuarioInicial = "<?php echo $items['tipo_usuario']; ?>";

  // Obtener los valores actuales de los campos
  var nombreActual = $('#nombre_user').val();
  var correoActual = $('#correo_user').val();
  var tipo_usuarioActual = $('select[name="tipo_usuario"]').val();

  // Verificar si no se ha editado ningún campo
  if (
    nombreInicial === nombreActual &&
    correoInicial === correoActual &&
    tipo_usuarioInicial === tipo_usuarioActual
  ) {
    Swal.fire('No changes have been made!', '', 'info');
    return;
  }

  Swal.fire({
    title: 'Do you want to save the changes?',
    showDenyButton: true,
    showCancelButton: true,
    confirmButtonText: 'Save',
    denyButtonText: `No Do not save`,
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: '../../model/model_modificar_usuario.php?id=<?php echo $items['id']; ?>',
        type: 'POST',
        data: $('#add_pelicula').serialize(),
        success: function(response) {
          if (response === 'success') {
            Swal.fire({
              title: 'Error saving changes!',  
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
              text: 'The change has been applied correctly.',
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
      Swal.fire('Changes were not saved!', '', 'info');
    }
  });
}
</script>
<?php
include("layout/bottom_floating.php");
include("../layout/footer_sesion.php");
?>