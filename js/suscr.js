$(function(){

	// Lista de docente
	$.post( '../../view/funciones/suscripcion.php' ).done( function(respuesta)
	{
		$( '#suscr' ).html( respuesta );
	});
	
	
	// Lista de Ciudades
	$( '#suscr' ).change( function()
	{
		var el_continente = $(this).val();
		$.post( '../../view/funciones/suspre.php', { continente: el_continente} ).done( function( respuesta )
		{
			$( '#precio' ).html( respuesta );
		});

	});


	
	
	

})
