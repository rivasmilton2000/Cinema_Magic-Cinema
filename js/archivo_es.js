/*ENVIAR DATOS EN JSON A LOGIN.PHP*/




jQuery(document).on('submit','#inicio_de_sesion', function(event) {

    event.preventDefault();




    jQuery.ajax({

        url: '../conexion/login_es.php',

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

                location.href = 'administrador/peliculas_session_es.php';

            }else if(respuesta.tipo == 'user'){

                location.href = 'usuario/peliculas_session_es.php';

            }

        }else{

            setTimeout(() => {

                $('.boton_iniciar_sesion').val('LOG IN');

                document.getElementById("error").innerHTML= Swal.fire({
					icon: 'error',
					title: 'Oops!...',
					text: 'Compruebe que los datos introducidos en los campos de correo electrónico o contraseña son correctos.',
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

            text: 'Las contraseñas no coinciden, inténtelo de nuevo.',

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

            url: '../conexion/registrar_usuario_es.php',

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

                        text: 'Este correo ya esta utilizado!'

                    });

                } else {

                    Swal.fire({

                        icon: 'success',

                        title: 'LISTO',

                        text: 'Se ha registrado correctamente!'

                    }).then(function() {

                        window.location.href = '../view/iniciar_sesion_es.php';

                    });

                }

            },

            error: function(xhr, status, error) {

                console.log(xhr.responseText);

            }

        });

    }

}