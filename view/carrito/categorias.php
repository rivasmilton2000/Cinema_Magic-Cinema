<?php
$host = "localhost";
$port = "5432";
$dbname = "cine_je";
$user = "postgres";
$password = "info2023";

$conexion = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conexion) {
    die("Error en la conexión: " . pg_last_error());
}

if (!empty($_POST)) {
    $nombre = $_POST['nombre'];
    $query = pg_query($conexion, "INSERT INTO categorias(categoria) VALUES ('$nombre')");
    if ($query) {
        header('Location: categorias.php');
    }
}
include("includes/header.php");
?>
<div class="d-sm-flex align-items-center justify-content-between mb-4 ">
    <h1 class="h3 mb-0 text-gray-800">Categories</h1>
    <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" id="abrirCategoria"><i class="fas fa-plus fa-sm text-white-50"></i> Add</a>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-hover table-bordered" style="width: 100%;">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = pg_query($conexion, "SELECT * FROM categorias ORDER BY id DESC");
                    while ($data = pg_fetch_assoc($query)) { ?>
                        <tr>
                            <td><?php echo $data['id']; ?></td>
                            <td><?php echo $data['categoria']; ?></td>
                            <td>
                                <form method="post" action="eliminar.php?accion=cli&id=<?php echo $data['id']; ?>" class="d-inline eliminar">
                                    <button class="btn btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div id="categorias" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="title">New Category</h5>
                <button class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="POST" autocomplete="off">
                    <div class="form-group">
                        <label for="nombre">Category</label>
                        <input id="nombre" class="form-control" type="text" name="nombre" placeholder="Category" required>
                    </div>
                    <button class="btn btn-primary" onclick="Addcategory(event)" type="submit">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
function Addcategory(event) {
  event.preventDefault()
  Swal.fire({
    title: 'Add?',
    text: 'You want to add this category?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, Add',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: 'categorias.php',
        type: 'POST',
        data: {
          nombre: $('#nombre').val()
        },
        success: function(response) {
          if (response == 'success') {
            Swal.fire('Error', 'Something went wrong', 'error');
            
          } else {
            event.preventDefault()
            Swal.fire('Added!', 'Susccessful added!', 'success');
            setTimeout(function() {
              location.reload();
            }, 3000);

          }
        },
        error: function(xhr, status, error) {
          Swal.fire('Error', 'Something went wrong ', 'error');
        }
      });
    }
  });
  
}
</script>
<?php include("includes/footer.php"); ?>