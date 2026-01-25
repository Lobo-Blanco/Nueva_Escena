function CheckFiles(campo) {
	var uploadFile = document.getElementById(campo);

	if (uploadFile.value.length > 0) {
		if( window.ActiveXObject ) {
			var fso = new ActiveXObject("Scripting.FileSystemObject");
			var thefile = fso.getFile(uploadFile.value);
			var sizeinbytes = thefile.size;
		} else {
			var sizeinbytes = uploadFile.files[0].size;
		}

		if (sizeinbytes > 20971520) {
			alert("El fichero es demasiado grande");
			return false;
		}
		return true;
		// document.getElementById("envia").disabled = false;
	}
	return false;
}

function Borrar(campo) {
	clave = document.getElementById("clave");

	if (campo == "ficheroImagen") {
		clave.value="imagedel";
	} else if (campo == "ficheroFlyer") {
		clave.value="flyerdel";
	}

	if (confirm("\u00BFEst\u00e1 seguro de querer borrar el elemento seleccionado?"))
		document.getElementById("frmDatos").submit();
	return;
}

function Enviar(campo) {
	clave = document.getElementById("clave");

	if (campo == "ficheroImagen") {
		clave.value="imageadd";
	} else if (campo == "ficheroFlyer") {
		clave.value="flyeradd";
	}

	if (CheckFiles(campo) && confirm("\u00BFEst\u00e1 seguro de querer enviar el elemento seleccionado?"))
		document.getElementById("frmDatos").submit();
	return;
}

function ValidarPass(formulario) {
	if (formulario.usuarios_password.value != formulario.usuarios_password2.value) {
		alert("Los passwords no coinciden");
		return false;
	}

	formulario.submit();

	return true;
}

function validarContacto() {
	if(document.getElementById("reserva_nombre").value==0) { //comprueba que no está vacío
		document.getElementById("reserva_nombre").focus();
		alert('No ha escrito el nombre');
		return false; //devolvemos el foco
	}
	if(!validarTelefono(document.getElementById("reserva_telefono").value)) { //comprueba que no está vacío
		document.getElementById("reserva_telefono").focus();
		alert('El numero de telefono no es correcto');
		return false; //devolvemos el foco
	}
	if(document.getElementById("reserva_entradas").value == 0) { //comprueba que no está vacío
		document.getElementById("reserva_entradas").focus();
		alert('No ha indicado entradas');
		return false; //devolvemos el foco
	}
	if(document.getElementById("reserva_email").value > 0 && !validarEmail(document.getElementById("reserva_email").value)) {  //comprueba que no está vacío
		document.getElementById("reserva_email").focus();
		alert('El email no es correcto');
		return false;
	}

	return true;
}
var numero = 0; //Esta es una variable de control para mantener nombres
            //diferentes de cada campo creado dinamicamente.

evento = function (evt) { //esta funcion nos devuelve el tipo de evento disparado
   return (!evt) ? event : evt;
}

//Aqui se hace lamagia... jejeje, esta funcion crea dinamicamente los nuevos campos file
addCampo = function () {
	//Creamos un nuevo div para que contenga el nuevo campo
	nDiv = document.createElement('div');
	//con esto se establece la clase de la div
	nDiv.className = 'archivo';
	//este es el id de la div, aqui la utilidad de la variable numero
	//nos permite darle un id unico
	nDiv.id = 'file' + (++numero);
	//creamos el input para el formulario:
	nCampo = document.createElement('input');
	//le damos un nombre, es importante que lo nombren como vector, pues todos los campos
	//compartiran el nombre en un arreglo, asi es mas facil procesar posteriormente con php
	nCampo.name = 'archivos[]';
	//Establecemos el tipo de campo
	nCampo.type = 'file';
	nCampo.multiple = true;

	// if (nCampo.addEventListener) {
	//	nCampo.addEventListener("Change", pullfiles, true);
	// } else {
	//	nCampo.attachEvent("onChange", pullfiles);
	// }

	nCampo.onchange = pullfiles;

	//Ahora creamos un link para poder eliminar un campo que ya no deseemos
	a = document.createElement('a');
	//El link debe tener el mismo nombre de la div padre, para efectos de localizarla y eliminarla
	a.name = nDiv.id;
	//Este link no debe ir a ningun lado
	a.href = '#';
	//Establecemos que dispare esta funcion en click
	a.onclick = elimCamp;
	//Con esto ponemos el texto del link
	a.innerHTML = 'Eliminar';
	//Bien es el momento de integrar lo que hemos creado al documento,
	//primero usamos la función appendChild para adicionar el campo file nuevo
	nDiv.appendChild(nCampo);
	//Adicionamos el Link
	nDiv.appendChild(a);
	//Ahora si recuerdan, en el html hay una div cuyo id es 'adjuntos', bien
	//con esta función obtenemos una referencia a ella para usar de nuevo appendChild
	//y adicionar la div que hemos creado, la cual contiene el campo file con su link de eliminación:
	container = document.getElementById('adjuntos');
	container.appendChild(nDiv);
}

//con esta función eliminamos el campo cuyo link de eliminación sea presionado
elimCamp = function (evt){
   evt = evento(evt);
   nCampo = rObj(evt);
   div = document.getElementById(nCampo.name);
   div.parentNode.removeChild(div);
}

//con esta función recuperamos una instancia del objeto que disparo el evento
rObj = function (evt) {
   return evt.srcElement ?  evt.srcElement : evt.target;
}

var pullfiles = function(){
	var div = document.getElementById("ficheros");
	var texto = "";

	if (window.File && window.FileReader && window.FileList && window.Blob && false) {
		// love the query selector
		var fileInput = document.querySelector("#myfiles");
		var files = fileInput.files;
		// cache files.length
		var fl=files.length;
		var i=0;
		// cache files.size
		var uploadsize = 0;

		while ( i < fl) {
			// get item
			// file = files.item(i);
			//or
			// file = files[i];
			// localize file var in the loop
			var file = files[i];
			texto = texto + (i+1) + ": " + file.name + ":" + file.size + "<br />";
			uploadsize += file.size;
			i++;
		}
	} else {
		var i=0;
		var fl=0;
		var uploadsize = 0;

		// La colección de elementos input en el div adjuntos
		input = document.getElementById("adjuntos").getElementsByTagName("input");

		while ( i < input.length ) {
			if (input[i].value.length == 0) {
				alert ("No ha indicado el fichero que quiere subir");
				return;
			} else {
				fl++;
				texto = texto + (i+1) + ": " + input[i].value;
				if( window.ActiveXObject ) {
					var fso = new ActiveXObject("Scripting.FileSystemObject");
					var thefile = fso.getFile(input[i].value);
					var sizeinbytes = thefile.size;
				} else {
					var sizeinbytes = input[i].files[0].size;
				}
				texto = texto + ":" + sizeinbytes +"<br />";
				uploadsize += sizeinbytes;
				i++;
			}
		}
	}

	if ( fl > 0 )
		if (uploadsize > 20971520) {
			alert("El envio supera la cantidad de 20 Mb");
		} else {
			document.getElementById("envia").disabled = false;
		}

	div.innerHTML = "Ficheros que se van a enviar:<br />" + texto;
}

// set the input element onchange to call pullfiles
// document.querySelector("#myfiles").onchange=pullfiles;

//a.t

function TableFilter() {
/*
  var input, filter, table, tr, td, i;
  input = document.getElementById("myInput");
  filter = input.value.toUpperCase();
  table = document.getElementById("myTable");
  tr = table.getElementsByTagName("tr");
  for (i = 0; i < tr.length; i++) {
    td = tr[i].getElementsByTagName("td")[0];
    if (td) {
      if (td.innerHTML.toUpperCase().indexOf(filter) > -1) {
        tr[i].style.display = "";
      } else {
        tr[i].style.display = "none";
      }
    }
  }
*/
  var input, filter, table, tr, td, i;
  input = document.getElementById("myInput");
  filter = input.value.toUpperCase();
  table = document.getElementById("myTable");
  tr = table.getElementsByTagName("tr");
  for (i = 1; i < tr.length; i++) {
    td = tr[i].cells;
    for (j=0;j < td.length; j++) {
	    if (td[j]) {
    	  if (td[j].innerHTML.toUpperCase().indexOf(filter) > -1) {
	        tr[i].style.display = "";
			break;
    	  } else {
	        tr[i].style.display = "none";
	      }
	    }
    }
  }

}