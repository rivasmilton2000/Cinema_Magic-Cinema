$(function(){

	// Lista de docente
	$.post( '../../view/funciones/customer.php' ).done( function(respuesta)
	{
		$( '#customer' ).html( respuesta );
	});
	
	
	// Lista de Ciudades
	$( '#customer' ).change( function()
	{
		var el_continente = $(this).val();

	});


	
	
	

})
