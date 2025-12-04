<?php
$host = 'localhost';
$port = '5432';
$dbname = 'cine_je';
$user = 'postgres';
$password = 'info2023';
$conexion = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conexion) {
    echo "Error al conectar a la base de datos.";
    exit;
}

if (isset($_POST)) {
    if (!empty($_POST)) {
        $nombre = $_POST['nombre'];
        $cantidad = $_POST['cantidad'];
        $descripcion = $_POST['descripcion'];
        $p_normal = $_POST['p_normal'];
        $categoria = $_POST['categoria'];
        $img = $_FILES['foto'];
        $name = $img['name'];
        $tmpname = $img['tmp_name'];
        $fecha = date("YmdHis");
        $foto = $fecha . ".jpg";
        $destino = "../../assets/img/" . $foto;
        $query = pg_query($conexion, "INSERT INTO productos(nombre, descripcion, precio_normal, cantidad, imagen, id_categoria) VALUES ('$nombre', '$descripcion', '$p_normal', $cantidad, '$foto', $categoria)");
       if ($query) {
       if (move_uploaded_file($tmpname, $destino)) {
        header('Location: productos.php');
        } else {
        echo "Error al mover el archivo.";
        echo "Mensaje de error: " . pg_last_error($conexion);
    }
} else {
    echo "Error al ejecutar la consulta.";
    echo "Mensaje de error: " . pg_last_error($conexion);
}

    }
}
include("includes/header.php");
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Products</h1>
    <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" id="abrirProducto"><i class="fas fa-plus fa-sm text-white-50"></i> Add</a>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-hover table-bordered" style="width: 100%;">
                <thead class="thead-dark">
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Category</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = pg_query($conexion, "SELECT p.*, c.id AS id_cat, c.categoria FROM productos p INNER JOIN categorias c ON c.id = p.id_categoria ORDER BY p.id DESC");
                    while ($data = pg_fetch_assoc($query)) { 
                    ?>
                        <tr>
                            <td><img class="img-thumbnail" src="../../assets/img/<?php echo $data['imagen']; ?>" width="50"></td>
                            <td><?php echo $data['nombre']; ?></td>
                            <td><?php echo $data['descripcion']; ?></td>
                            <td><?php echo $data['precio_normal']; ?></td>
                            <td><?php echo $data['cantidad']; ?></td>
                            <td><?php echo $data['categoria']; ?></td>
                            <td>
                                <form method="post" action="eliminar.php?accion=pro&id=<?php echo $data['id']; ?>" class="d-inline eliminar">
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

<div id="productos" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="title">New Product</h5>
                <button class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="POST" enctype="multipart/form-data" autocomplete="off">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nombre">Name</label>
                                <input id="nombre" class="form-control" type="text" name="nombre" placeholder="Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cantidad">Quantity</label>
                                <input id="cantidad" class="form-control" type="number" name="cantidad" placeholder="Quantity" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="descripcion">Description</label>
                                <textarea id="descripcion" class="form-control" name="descripcion" placeholder="Description" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="p_normal">Price</label>
                                <input id="p_normal" class="form-control" type="text" name="p_normal"  placeholder="Price" required>
                            </div>
                        </div>
                        <!-- <div class="col-md-6">
                            <div class="form-group">
                                <label for="p_rebajado">Price with discount</label>
                                <input id="p_rebajado" class="form-control" type="text" name="p_rebajado" placeholder="Price with discount" required>
                            </div>
                        </div> -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="categoria">Category</label>
                                <select id="categoria" class="form-control" name="categoria" required>
                                    <?php
                                    $categorias = pg_query($conexion, "SELECT * FROM categorias");
                                    while ($cat = pg_fetch_assoc($categorias)) { 
                                    ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['categoria']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="imagen">Image</label>
                                <input type="file" class="form-control" accept="image/png, image/gif, image/jpeg" name="foto" required>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
        $('form').submit(function(e) {
            e.preventDefault();
            var form = $(this);
            var url = form.attr('action');
            var formData = new FormData(form[0]);
            var cantidad = formData.get('cantidad');
            
        if (cantidad < 1 || cantidad > 300) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Negative quantities, and quantities greater than 300 of products are not allowed.',
                confirmButtonText: 'Aceptar'
            });
            return false;
        }
            
            var p_normal = formData.get('p_normal');
            var numbers = /^[0-9.]+$/;

            if (!numbers.test(p_normal)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Only numbers and dots are allowed in the price field.',
                    confirmButtonText: 'Aceptar'
                });
                return false;
            }

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Confirmation',
                            text: data.message,
                            confirmButtonText: 'Accept'
                        }).then(function() {
                            window.location.href = 'productos.php';
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message,
                            confirmButtonText: 'Accept'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'There was an error in the application.',
                        confirmButtonText: 'Accept'
                    });
                }
            });
        });
    });
</script>
<?php include("includes/footer.php"); ?>