<?php
include("../../controller/administrador_session.php");
include("../../conexion/conexion.php");
include("../../model/model_administrar.php");
include("../layout/header_sesion_admin.php");
?>

<br>
<h3 class="white-text center">Administration</h3>
<div class="row">
    <div class="col s12" style="padding: 0;">
      <ul class="tabs red">
        <li class="tab col s2"><a href="#movies">Movies</a></li>
        <li class="tab col s2"><a href="#users">Users</a></li>
        <li class="tab col s2"><a href="#comments">Comments</a></li>
		<li class="tab col s2"><a href="#purchases">Purchases</a></li>
		<li class="tab col s2"><a href="#tickets">Purchases Tickets</a></li>
      </ul>
    </div>

    <div id="movies" class="col s12" style="padding: 0;">
    	<div class="red">
			<table class="highlight">
				<thead>
       				<tr>
			            <th>ID</th>
			            <th>Movie</th>
			            <th>Gender</th>
						<th>Duration</th>
						<th>Cost</th>
			            <th>Description</th>
				        <th>Trailer</th>
			            <th>Link</th>
			            <th>Options 🛠️</th>
       				</tr>
   				</thead>

				<tbody>
					<?php foreach($datos as $items){ ?>
		          	<tr>
			            <td><?=$items['id'];?></td>
			            <td><?=$items['nombre'];?></td>
			            <td><?=$items['genero'];?></td>
						<td><?=$items['duracion'];?></td>
			            <td><?=$items['cost'];?></td>
			            <td><?=$items['descripcion'];?></td>
			            <td><?=$items['trailer'];?></td>
			            <td><?=$items['link_pelicula'];?></td>
			            <td class="center">
			          		<a href="modificar.php?id=<?=$items['id']?>" class="btn yellow darken-3 white-text" mar>Edit</a>
			          		<br>
							<br>
			            	<a href="../../controller/eliminar.php?id=<?=$items['id'];?>" onclick="return eliminarpelicula(<?=$items['id'];?>);" class="btn red darken-3 white-text">Delete</a>
			            </td>
		          	</tr>
					<?php } ?>
		        </tbody>
			</table>
		</div>
    </div>

    <div id="users" class="col s12" style="padding: 0;">
		<div class="white">
			<table class="highlight">
				<thead>
       				<tr>
			            <th>ID</th>
			            <th>User</th>
			            <th>Mail</th>
			            <th>Type of user</th>
			            <th>Options ❌</th>
       				</tr>
   				</thead>

				<tbody>
					<?php foreach($datos2 as $items){ ?>
		          	<tr>
			            <td><?=$items['id'];?></td>
			            <td><?=$items['nombre'];?></td>
			            <td><?=$items['correo'];?></td>
			            <td><?=$items['tipo_usuario'];?></td>
			            <td class="center">
			            	<a href="modificar_usuario.php?id=<?=$items['id']?>" class="btn yellow darken-3 white-text">Edit</a>
			            	<br>
			            	<a href="../../controller/eliminar_usuario.php?id=<?=$items['id'];?>" onclick="return eliminarusuario(<?=$items['id'];?>);" class="btn red darken-3 white-text">Delete</a>
			            </td>
		          	</tr>
					<?php } ?>
		        </tbody>
			</table>
		</div>
    </div>

    <div id="comments" class="col s12" style="padding: 0;">
		<div class="white">
			<table class="highlight">
				<thead>
       				<tr>
			            <th>ID</th>
			            <th>Movie ID</th>
			            <th>Comment</th>
			            <th>Date</th>
			            <th>User</th>
			            <th>Mail</th>
			            <th>Options ❌</th>
       				</tr>
   				</thead>

				<tbody>
					<?php foreach($datos3 as $items){ ?>
		          	<tr>
			            <td><?=$items['id'];?></td>
			            <td><?=$items['pelicula_id'];?></td>
			            <td><?=$items['comentario'];?></td>
			            <td><?=$items['fecha'];?></td>
			            <td><?=$items['nombre'];?></td>
			            <td><?=$items['correo'];?></td>
			            <td class="center"><a href="../../controller/eliminar_comentario.php?id=<?=$items['id'];?>" onclick="return eliminar(<?=$items['id'];?>);" class="btn red darken-3 white-text">Eliminar</a></td>
		          	</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
    </div>

    <div id="purchases" class="col s12" style="padding: 0;">
		<div class="white">
			<table class="highlight">
				<thead>
       				<tr>
			            <th>ID</th>
			            <th>Transaction</th>
			            <th>Name</th>
			            <th>Mail</th>
			            <th>Direction</th>
			            <th>Date</th>
			            <th>Total</th>
						<th>Status</th>
       				</tr>
   				</thead>

				<tbody>
					<?php foreach($datos5 as $items){ ?>
		          	<tr>
			            <td><?=$items['id'];?></td>
			            <td><?=$items['transaccion'];?></td>
			            <td><?=$items['nombre'];?></td>
			            <td><?=$items['email'];?></td>
			            <td><?=$items['direccion'];?></td>
			            <td><?=$items['fecha'];?></td>
			            <td><?=$items['total'];?></td>
						<td><?=$items['estado'];?></td>
						<td class="center">
						<a href="modificar_pedidos.php?id=<?=$items['id']?>" class="btn yellow darken-3 white-text">Edit</a>
						</td>
		          	</tr>
		          	</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
    </div>
	<div id="tickets" class="col s12" style="padding: 0;">
		<div class="white">
			<table class="highlight">
				<thead>
       				<tr>
			            <th>ID</th>
			            <th>Pholio</th>
			            <th>Movie</th>
			            <th>Movie date</th>
						<th>Sala</th>
			            <th>Start Time</th>
						<th>Finish Time</th>
			            <th>Ticket</th>
			            <th>Total</th>
						<th>Date of purchase</th>
       				</tr>
   				</thead>

				<tbody>
					<?php foreach($datos6 as $items){ ?>
		          	<tr>
			            <td><?=$items['id'];?></td>
			            <td><?=$items['folio'];?></td>
			            <td><?=$items['pelicula'];?></td>
			            <td><?=$items['fecha'];?></td>
			            <td><?=$items['sala'];?></td>
			            <td><?=$items['hora'];?></td>
			            <td><?=$items['termina'];?></td>
						<td><?=$items['boleto'];?></td>
						<td><?=$items['total'];?></td>
						<td><?=$items['fecha_creacion'];?></td>
		          	</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
    </div>
</div>


<script type="text/javascript">
function eliminar(id) {
  event.preventDefault();
  Swal.fire({
    title: 'Are you sure?',
    text: 'This action cannot be undone!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: '../../controller/eliminar_comentario.php?id=' + id,
        type: 'GET',
        success: function(response) {
          Swal.fire(
            'Deleted!',
            'The comment was successfully deleted!',
            'success'
          );

          setTimeout(function() {
            location.reload();
          }, 3000);
        },
        error: function(xhr, status, error) {
          // Manejar los errores de la solicitud AJAX, si es necesario
        }
      });
    }
  });
}

function eliminarusuario(id) {
	event.preventDefault()
  Swal.fire({
    title: 'Are you sure?',
    text: 'This action cannot be undone!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
		url: '../../controller/eliminar_usuario.php?id=' + id,
        type: 'GET',
        success: function(response) {
          location.reload();
        },
        error: function(xhr, status, error) {
        }
      });
    }
  });
}

function eliminarpelicula(id) {
	event.preventDefault()
  Swal.fire({
    title: 'Are you sure?',
    text: 'This action cannot be undone!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
		url: '../../controller/eliminar.php?id=' + id,
        type: 'GET',
        success: function(response) {
          location.reload();
		  
        },
        error: function(xhr, status, error) {
        }
      });
    }
  });
}



	$(document).ready(function(){
    $('.tabs').tabs();
  });     
</script>

<?php

include("../layout/footer_sesion.php");
?>
