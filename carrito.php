<?php require_once "conexion/conexioncarrito.php";
require_once "conexion/config.php";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="https://sdk.mercadopago.com/js/v2"></script>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <title>Magic Cinema</title>
    <!-- Favicon-->
    <link rel="icon" href="img/logo/icon.png" type="image/png" />>
    <!-- Bootstrap icons-->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" /> -->
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/stylescarrito.css" rel="stylesheet" />
    <link href="css/estiloscarrito.css" rel="stylesheet" />
    <link href="assets1/img/favicon.png" rel="icon">
    <link href="assets1/img/apple-touch-icon.png" rel="apple-touch-icon">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/AlertifyJS/1.13.1/css/alertify.min.css" />

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets1/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets1/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets1/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets1/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets1/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets1/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/AlertifyJS/1.13.1/css/alertify.min.css" />
    <!-- Template Main CSS File -->
    <link href="assets1/css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Navigation-->
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <a class="navbar-brand">Magic Cinema</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                    <ul></ul>
                    <ul></ul>
                    <ul></ul>
                    <ul></ul>
                    <ul></ul>
                    <ul></ul>
                    <ul></ul>
                    <ul></ul>
                    <ul></ul>
                    <ul></ul>
                    <ul></ul>
                    <ul></ul>
                    <ul></ul>

                     <a class="btn btn-outline-dark mt-auto pr-0" type='button'  value='Back'  onClick='history.go(-1);'>Back</a>
                    

                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <section id="cta" class="cta">
        <header>
            <div class="container px-4 px-lg-5 my-5">
                <div class="text-center text-white">
                    <h1 class="display-4 fw-bolder">MAGIC CINEMA</h1>

                </div>
            </div>
        </header>

    </section><!-- End Cta Section -->
    <section class="py-5">
        <div class="container px-4 px-lg-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-hover">

                            <table class="table table-hover table-bordered" style="width: 100%;">
                                <thead class="thead-dark">
                                    <thead>
                                        <tr>

                                            <th>Image</th>
                                            <th>Product</th>
                                            <th>Description</th>
                                            <th>Amount</th>
                                            <th>Total</th>

                                        </tr>
                                    </thead>
                                <tbody id="tblCarrito">

                                </tbody>
                            </table>
                    </div>
                </div>


            </div>
        </div>
        <div class="col-md-5 ms-auto">
            <h4>Order Total:$ <span id="total_pagar">0.00</span></h4>
            <div class="d-grid gap-2">
                <div id="paypal-button-container"></div>
                <button class="btn btn-warning" type="button" id="btnVaciar" onclick="vaciarcarrito()">Empty
                    cart</button>
            </div>
        </div>
        </div>
        </div>
    </section>
    <script>

        var cartItems = [];

        function addToCart(item) {
            cartItems.push(item);
        }

        function vaciarcarrito() {
            if (cartItems.length == 0) {
                Swal.fire({
                    title: 'Empty Cart',
                    text: 'Empty Cart',
                    icon: 'info',
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            } else {
                Swal.fire({
                    title: 'Delete',
                    text: '',
                    icon: 'success',
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        cartItems = [];
                        $('#carrito').text(0);
                    }
                });
            }
        }


    </script>





    <br>
    <br>

    <!-- Footer-->
    </script>
    <footer class="py-5 bg-dark">
        <div class="container">
            <p class="m-0 text-center text-white">Copyright &copy; Magic Cinema 2023</p>
        </div>
    </footer>
    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/jquerycarrito-3.6.0.min.js"></script>
    <script
        src="https://www.paypal.com/sdk/js?client-id=AR4aVBUOSg9FV4p-vWi6kTHm-OCVMc3BpBp3V5JMh4ysci3SLuVwv642fq2vohrHF2rJ6MPHes7KEAFV&currency=USD<?php echo CLIENT_ID; ?>&locale=<?php echo LOCALE; ?>"></script>
    <script src="js/scriptscarrito.js"></script>

    <script>
        $(document).ready(function () {
            mostrarCarrito();
        });
        function mostrarCarrito() {
            if (localStorage.getItem("productos") != null) {
                let array = JSON.parse(localStorage.getItem('productos'));
                if (array.length > 0) {
                    $.ajax({
                        url: 'ajax.php',
                        type: 'POST',
                        async: true,
                        data: {
                            action: 'buscar',
                            data: array
                        },
                        success: function (response) {
                            console.log(response);
                            const res = JSON.parse(response);
                            let html = '';
                            res.datos.forEach(element => {
                                html += `
                            <tr>
                                </br>
                                <td><img class="img-thumbnail" src="assets/img/${element.image}" height="100" width="100"></td>
                                </br>
                                <td>${element.nombre}</td>
                                
                                <td>${element.descripcion}</td>
                                <td>1</td>
                                <td>$${element.precio}</td>
                                
                            </tr>
                            `;
                            });
                            $('#tblCarrito').html(html);
                            $('#total_pagar').text(res.total);
                            renderizarBotonPayPal(res); // Invocar la función renderizarBotonPayPal() con el objeto res
                        },
                        error: function (error) {
                            console.log(error);
                        }
                    });
                }
            }
        }



        function renderizarBotonPayPal(res) {
            paypal.Buttons({
                style: {
                    color: 'blue',
                    shape: 'pill',
                    label: 'pay'
                },
                createOrder: function (data, actions) {
                    // This function sets up the details of the transaction, including the amount and line item details.
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: res.total
                            }
                        }]
                    });
                },

                onApprove: function (data, actions) {
                    return actions.order.capture().then(function (details) {
                        var carritoData = $('#carrito-form').serialize();
                        var timestamp = new Date().getTime();
                        var randomNum = Math.floor(Math.random() * 1000000);
                        var numeroTransaccion = timestamp + '-' + randomNum;
                        Swal.fire({
      title: 'Successful purchase!',
      text: 'Transaction completed by ' + details.payer.name.given_name,
      icon: 'success',
      confirmButtonText: 'Close'
    });

                        $.ajax({
                            url: 'guardar_transaccion.php',
                            type: 'POST',
                            data: {
                                numero_transaccion: numeroTransaccion,
                                total: '$' + res.total,
                                given_name: details.payer.name.given_name,

                                email: details.payer.email_address,
                                line1: details.purchase_units[0].shipping.address.address_line_1
                            },
                            success: function (response) {
                                console.log('Insert realizado correctamente');
                            },
                            error: function (error) {
                                console.log('Error al realizar el insert:', error);
                            }
                        });
                    });
                }
            }).render('#paypal-button-container');

        }

        function eliminarProducto(id) {
            let array = JSON.parse(localStorage.getItem('productos'));
            let index = array.findIndex(item => item.id == id);
            array.splice(index, 1);
            localStorage.setItem('productos', JSON.stringify(array));
            $(`#paypal-button-container-${id}`).remove(); // Eliminar el botón de PayPal correspondiente
            mostrarCarrito();
        }
    </script>


</body>


</html>