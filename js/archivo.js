/*ENVIAR DATOS EN JSON A LOGIN.PHP*/




jQuery(document).on('submit','#inicio_de_sesion', function(event) {

    event.preventDefault();




    jQuery.ajax({

        url: '../conexion/login.php',

        type: 'POST',

        dataType: 'json',

        data: $(this).serialize(),

        beforeSend() {

            $('.boton_iniciar_sesion').val('...');

        }

    })

    .done(respuesta => {

        console.log(respuesta);

        if(!respuesta.error){

            if(respuesta.tipo == 'admin'){

                location.href = 'administrador/peliculas_session.php';

            }else if(respuesta.tipo == 'user'){

                location.href = 'usuario/peliculas_session.php';

            }

        }else{

            setTimeout(() => {

                $('.boton_iniciar_sesion').val('LOG IN');

                document.getElementById("error").innerHTML= Swal.fire({
					icon: 'error',
					title: 'Oops!...',
					text: 'Verify that the data entered in the email or password fields are correct.',
					})

                $("#contrasena_iniciar_sesion").val("");

            }, 3000);

        }

    })

    .fail(resp => {

        console.log(resp.responseText);

    })

    .always(() => {

        console.log("complete");

    });

});




/*VALIDANDO REGISTROS DE USUARIO*/




function registrar(){

    const nombre = $("#nombre_registrate").val();

    const correo = $("#correo_registrate").val();

    const contrasena = $("#contrasena_registrate").val();

    const contrasena_confirmar = $("#contrasena_registrate_confirmar").val();




    let nombre_good ="";

    let correo_good ="";

    let contrasena_good ="";




    if(nombre == ""){

        document.getElementById("error_nombre").innerHTML= "Nombre vacío";

    }else{

        document.getElementById("error_nombre").innerHTML= "";

        nombre_good = nombre;

    }




    if(correo == ""){

        document.getElementById("error_correo").innerHTML= "Correo vacío";

    }else{

        document.getElementById("error_correo").innerHTML= "";

        correo_good = correo;

    }




    if(contrasena == ""){

        document.getElementById("error_contrasena").innerHTML= "Contraseña vacía";

    }else{

        document.getElementById("error_contrasena").innerHTML= Swal.fire({

            icon: 'error',

            title: 'Oops!...',

            text: 'Passwords do not match, please try again!',

            });
			$("#error_contrasena").text('').addClass("red white-text");
        if(contrasena != contrasena_confirmar){

            document.getElementById("error_confirmacion").innerHTML= "";

        }else if(contrasena == contrasena_confirmar){

            document.getElementById("error_confirmacion").innerHTML= "";

            contrasena_good = contrasena;

        }

    }




    //ENVIANDO DATOS A REGISTRAR_USUARIO.PHP

    if (nombre_good != "" && correo_good != "" && contrasena_good != ""){

        $.ajax({

            url: '../conexion/registrar_usuario.php',

            type: 'GET',

            data: {

                nom: nombre_good,

                correoo: correo_good,

                contra: contrasena_good

            },

            success: function(response) {

                if (response === "existente") {

                    Swal.fire({

                        icon: 'error',

                        title: 'Oops...',

                        text: 'This email already exists!'

                    });

                } else {

                    Swal.fire({

                        icon: 'success',

                        title: 'Success',

                        text: 'You have successfully registered!'

                    }).then(function() {

                        window.location.href = '../view/iniciar_sesion.php';

                    });

                }

            },

            error: function(xhr, status, error) {

                console.log(xhr.responseText);

            }

        });

    }

}