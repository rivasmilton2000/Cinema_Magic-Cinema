<div class="fixed-action-btn">
  <a class="btn-floating btn-large orange darken-2 pulse">
    <i class="large material-icons">mode_edit</i>
  </a>
  <ul>
    <li><a href="administrar.php" class="btn-floating green"><i class="material-icons">contacts</i></a></li>
    <li><a href="add_pelicula.php" class="btn-floating blue"><i class="material-icons">cloud_upload</i></a></li>
    <li><a href="../../view2/createsala.php" class="btn-floating silver"><i class="material-icons">video_chat</i></a></li>
    <li><a href="../carrito/categorias.php" class="btn-floating pink"><i class="material-icons">shop</i></a></li>
    <li><a href="../carrito/productos.php" class="btn-floating black"><i class="material-icons">shopping_cart</i></a></li>
  </ul>
</div>

<!--BOTOM FLOTANTE JS-->
<script type="text/javascript">
$(document).ready(function(){
    $('.fixed-action-btn').floatingActionButton();
  });

//options select
  $(document).ready(function(){
    $('select').formSelect();
  });
</script>