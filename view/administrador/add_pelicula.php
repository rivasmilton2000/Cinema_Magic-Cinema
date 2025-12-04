<?php include("../../controller/administrador_session.php"); ?>
<?php include("../layout/header_sesion_admin.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">
<script>
function onlyAlphabetsSpaceComma(event) {
  var charCode = event.keyCode;
  var character = String.fromCharCode(charCode);
  var allowedCharacters = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ ,";
  if (allowedCharacters.indexOf(character) === -1) {
    return false;
  } else {
    return true;
  }
}
</script>
<script>
function onlyNumbersAndHM (event) {
  var charCode = event.keyCode;
  var character = String.fromCharCode(charCode);
  var allowedCharacters = "0123456789 ,hHmM";
  if (allowedCharacters.indexOf(character) === -1) {
    return false;
  } else {
    return true;
  }
}
</script>
<script>
function onlyNumbersAndDollar(event) {
  var charCode = event.keyCode;
  var character = String.fromCharCode(charCode);
  var allowedCharacters = "0123456789 ,.$";
  if (allowedCharacters.indexOf(character) === -1) {
    return false;
  } else {
    return true;
  }
}
</script>
<script>
function onlyAlphabetsNumbersSpaceCommaPeriod(event) {
  var charCode = event.keyCode;
  var character = String.fromCharCode(charCode);
  var allowedCharacters = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789 ,.";
  if (allowedCharacters.indexOf(character) === -1) {
    return false;
  } else {
    return true;
  }
}
</script>
<br>
<div class="container">
	<h2 class="white-text center">Add Movies</h2>
	<br>
  <div class="row white">
    <br>
    <form class="col s12" method="post" action="../../controller/guardar_pelicula.php" enctype="multipart/form-data" id="add_pelicula">
      <div class="row">
        <div class="input-field col s12 l6">
          <i class="material-icons prefix">title</i>
          <input id="nombre_add" name="nombre_add" type="text" class="validate" required="">
          <label for="nombre_add">Title:</label>
        </div>
        <div class="input-field col s12 l6">
          <i class="material-icons prefix">live_tv</i>
          <input id="genero_add" name="genero_add" type="text" onkeypress="return onlyAlphabetsSpaceComma(event)" class="validate" required="">
          <label for="genero_add">Genre:</label>
        </div>
        <div class="input-field col s12 l6">
          <i class="material-icons prefix">access_time</i>
          <input id="duracion_add" name="duracion_add" type="text" onkeypress="return onlyNumbersAndHM(event)" class="validate" required="">
          <label for="duracion_add">Duration:</label>
        </div>
        <div class="input-field col s12 l6">
          <i class="material-icons prefix">attach_money</i>
          <input id="cost_add" name="cost_add" type="text" onkeypress=" return onlyNumbersAndDollar(event)" class="validate" required="">
          <label for="cost_add">Cost:</label>
        </div>
		<div class="input-field col s12 l12">
          <i class="material-icons prefix">info</i>
          <textarea id="descripcion_add" name="descripcion_add" class="materialize-textarea" onkeypress=" return onlyAlphabetsNumbersSpaceCommaPeriod(event)" required=""></textarea>
          <label for="descripcion_add">Description:</label>
        </div>
         <div class="input-field col s12 l12">
          <i class="material-icons prefix">theaters</i>
          <textarea id="link_add" name="link_add" class="materialize-textarea" required=""></textarea>
          <label for="link_add">Link Trailer 1:</label>
        </div>
        <div class="input-field col s12 l12">
          <i class="material-icons prefix">insert_link</i>
          <textarea id="trailer_add" name="trailer_add" class="materialize-textarea" required=""></textarea>
          <label for="trailer_add">Link Trailer 2:</label>
        </div>
        <div class="file-field col s12 l6 input-field">
      		<div class="btn green darken-4">
        		<span>Select Poster:</span>
        		<input type="file" name="imagen" accept="image/png, image/gif, image/jpeg" required="">
      		</div>
      		<div class="file-path-wrapper">
        		<input class="file-path validate" type="text">
      		</div>
    	</div>
      <div class="file-field col s12 l6 input-field">
          <div class="btn orange darken-4">
            <span>Select Background:</span>
            <input type="file" name="imagen_bg"  accept="image/png, image/gif, image/jpeg" required="">
          </div>
          <div class="file-path-wrapper">
            <input class="file-path validate" type="text">
          </div>
      </div>
      </div>
      <br>
       	<center><button class="btn waves-effect waves-light blue darken-4 btn-large" type="submit" name="action">ADD
    		<i class="material-icons right">send</i>
  		</button></center>
		<br><br>
    </form>
  </div>
</div>

<?php
if (isset($_GET['m'])) {
    if ($_GET['m'] == "true") {
        echo '<script>
                Swal.fire({
                    icon: "success",
                    title: "Processing...",
                    text: "Movie added!",
                    footer: "<a href=\'\'>See the movie listings!</a>"
                });
              </script>';
    } else {
        echo '<script>
                Swal.fire({
                    icon: "error",
                    title: "Oops!...",
                    text: "There was an error when adding the movie!",
                    footer: "<a href=\'\'>Verify that the posters and movie title are correct.</a>"
                });
              </script>';
    }
}
?>

<?php
include("layout/bottom_floating.php");
include("../layout/footer_sesion.php");
?>