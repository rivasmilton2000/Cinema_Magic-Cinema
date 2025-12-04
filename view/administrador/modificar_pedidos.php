<?php

require_once("../../conexion/conexion.php");

$id = $_GET["id"];

$sql = "SELECT * FROM pedidos WHERE id =" .$id;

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
	<h2 class="white-text center">Modify Purchases</h2>
	<br>
  <div class="row white">
    <br>
    <form class="col s12" method="post" action="../../model/model_modificar_pedidos.php?id=<?=$items['id'];?>" enctype="multipart/form-data" id="add_pelicula">
      <div class="row">
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">receipt_long</i>
          <input id="transaccion_add" name="transaccion_add" type="text" class="validate" readonly="readonly" value="<?php echo $items['transaccion']; ?>" required="">
          <label for="transaccion_add">Transacction:</label>
        </div>
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">badge</i>
          <input id="nombre_add" name="nombre_add" type="text" class="validate" readonly="readonly" value="<?php echo $items['nombre'];?>" required="">
          <label for="nombre_add">Name of User:</label>
        </div>
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">mail</i>
          <input id="email_add" name="email_add" type="text" class="validate" readonly="readonly" value="<?php echo $items['email'];?>" required="">
          <label for="email_add">Mail of User:</label>
        </div>
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">pin_drop</i>
          <input id="direccion_add" name="direccion_add" type="text" class="validate" readonly="readonly" value="<?php echo $items['direccion'];?>" required="">
          <label for="direccion_add">Direction:</label>
        </div>
		<div class="input-field col s12 l12">
          <i class="material-icons prefix">calendar_month</i>
          <input id="fecha_add" name="fecha_add" type="text" class="validate" readonly="readonly" value="<?php echo $items['fecha'];?>" required=""></input>
          <label for="fecha_add">Date:</label>
        </div>
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">payments</i>
          <input id="total_add" name="total_add" type="text" class="validate" readonly="readonly" value="<?php echo $items['total'];?>" required=""></input>
          <label for="total_add">Total Price:</label>
        </div>
        <div class="input-field col s12">
        <i class="material-icons prefix">check_circle</i>
            <select name="estado_add">
              <option value="incomplete" selected>Incomplete</option>
              <option value="complete">Complete</option>
            </select>
            <label>Status of Purchase</label>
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
  var transaccionInicial = "<?= $items['transaccion']; ?>";
  var nombreInicial = "<?= $items['nombre']; ?>";
  var emailInicial = "<?= $items['email']; ?>";
  var direccionInicial = "<?= $items['direccion']; ?>";
  var fechaInicial = "<?= $items['fecha']; ?>";
  var totalInicial = "<?= $items['total']; ?>";
  var estadoInicial = "<?= $items['estado']; ?>";

  // Obtener los valores actuales de los campos
  var transaccionActual = $('#transaccion_add').val();
  var nombreActual = $('#nombre_add').val();
  var emailActual = $('#email_add').val();
  var direccionActual = $('#direccion_add').val();
  var fechaActual = $('#fecha_add').val();
  var totalActual = $('#total_add').val();
  var estadoActual = $('select[name="estado_add"]').val();

  // Verificar si no se ha editado ningún campo
  if (
    transaccionInicial === transaccionActual &&
    nombreInicial === nombreActual &&
    emailInicial === emailActual &&
    direccionInicial === direccionActual &&
    fechaInicial === fechaActual &&
    totalInicial === totalActual &&
    estadoInicial === estadoActual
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
        url: '../../model/model_modificar_pedidos.php?id=<?= $items['id']; ?>',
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