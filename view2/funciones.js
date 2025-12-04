function sumar() {
	var x = ad.cont.value;
	if (ad.boleto.value * 1 < x) {

		ad.boleto.value = ad.boleto.value * 1 + 1;
		ad.precio.value = ad.costo.value * ad.boleto.value;

	} else {
		return false;

	}


}

function restar() {
	if (ad.boleto.value == 1) {
		return false;
	} else {

		ad.boleto.value = ad.boleto.value * 1 - 1;
		ad.precio.value = ad.costo.value * ad.boleto.value;
	}

}
function cambiarImagen(img) {
	if (img.src.endsWith("imag/seat_0.png")) {
		img.src = "imag/seat_5.png";
	} else {
		img.src = "imag/seat_0.png";
	}
}

/*function limitar(grupo, imagen_id) {
	var limite = ad.sol.value;
	var grupo = document.getElementsByName(grupo);

	const image = document.getElementById(imagen_id);
	console.log(image);
	console.log(imagen_id);
	cambiarImagen(image);

	for (var i = 0; i < grupo.length; i++) {
		grupo[i].onchange = function () {
			var tildados = 0
			for (var i = 0; i < grupo.length; i++)
				tildados += (grupo[i].checked) ? 1 : 0
			if (tildados > limite) {

				this.checked = false
				//return false;

			}
			else {

			}
			
		}
	}

}
*/

function limitar(checkbox, imagenId) {
	var limite = parseInt(ad.sol.value);
	var checkboxes = document.getElementsByName(checkbox.name);
	var tildados = 0;

	for (var i = 0; i < checkboxes.length; i++) {
		if (checkboxes[i].checked) {
			tildados++;
		}
	}

	if (tildados > limite) {
		checkbox.checked = false;
	}
	if (!(tildados > limite)) {

		cambiarImagen(document.getElementById(imagenId));
	}
}


function limit() {
	var limite = ad.sol.value;
	var b = 0, chk = document.getElementsByName("checkid[]")
	for (j = 0; j < chk.length; j++) {
		if (chk.item(j).checked == true) {
			b++;
		}
	}

	if (b < limite) {
		alert("Falta selecionar asientos");

		return false;
	}
}


function solonumeros() {

	if ((event.keyCode < 48) || (event.keyCode > 57)) {
		event.returnValue = false;

	}



}


function validar() {

	if (form.notarjeta.value == "") {
		alert("Ingrese No.tarjeta");
		form.notarjeta.focus();

		return false;
	} if (form.notarjeta.value.length < 16) {
		alert("Se necesitan 16 digitos");
		form.notarjeta.focus();

		return false;
	}

	if (form.digito.value == "") {
		alert("Ingrese los 3 digitos");
		form.digito.focus();
		return false;
	}
	if (form.digito.value.length < 3) {
		alert("Se necesitan 3 digitos");
		form.digito.focus();

		return false;
	}
	// if ($row2=$resultado2->fetch_assoc()) {



	// };


	else {
		return true;
	}
}








