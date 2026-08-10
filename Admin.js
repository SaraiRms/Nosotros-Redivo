function entroEnFoco(elemento) {
	elemento.className='enfoco';
}

function salioDeFoco(elemento) {
	elemento.className='';
	
}

function revisarObligatorio(elemento) {
	if (elemento.value=="") {
		elemento.className='error';	
        alert("El usuario esta vacio");
	} else {
		elemento.className='';	
	}
}

function revisarLongitud(elemento, minimoDeseado) {
	if (elemento.value!="") {
		var dato = elemento.value;
		if (dato.length<minimoDeseado) {
			elemento.className='error';	
            alert("La contraseña debe ser de 8 caracteres");
		} else {
			elemento.className='';	
		}
	}
}

function revisarNumerico(elemento) {
	if (elemento.value!="") {
		var dato = elemento.value;
		if (isNaN(dato)) {
			elemento.className='error';
            alert("Debe ser un valor numérico.");
		} else {
			if (dato>=5) {
				elemento.className='';
			} else {
				elemento.className='error';
				alert("La cantidad minima es de $5 pesos.");
			}
		}
	}
}