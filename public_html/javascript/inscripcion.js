document.addEventListener('DOMContentLoaded', function() {
	preparaCursos();
})

function validarInscripcion(f) {
	// Calculamos la edad a fecha 01-10-xxxx para ver si necesitamos datos del tutor

	var hoy = new Date();
	var annoInicio = hoy.getFullYear() - (hoy.getMonth() >= 6 ? 0 : 1);
	var edadInicio;
	var target = document.getElementById('forminscripcion');

	with (document.frmInscripcion) {
		//edadInicio = calcularEdad(elements['alumno[FechaNacimiento]'].value, (annoInicio + "-10-01"));

		var opts = {
			  lines: 13 // The number of lines to draw
			, length: 44 // The length of each line
			, width: 16 // The line thickness
			, radius: 42 // The radius of the inner circle
			, scale: 1 // Scales overall size of the spinner
			, corners: 0.4 // Corner roundness (0..1)
			, color: '#000' // #rgb or #rrggbb or array of colors
			, opacity: 0.15 // Opacity of the lines
			, rotate: 10 // The rotation offset
			, direction: 1 // 1: clockwise, -1: counterclockwise
			, speed: 0.7 // Rounds per second
			, trail: 50 // Afterglow percentage
			, fps: 20 // Frames per second when using setTimeout() as a fallback for CSS
			, zIndex: 2e9 // The z-index (defaults to 2000000000)
			, className: 'spinner' // The CSS class to assign to the spinner
			, top: '50%' // Top position relative to parent
			, left: '51%' // Left position relative to parent
			, shadow: false // Whether to render a shadow
			, hwaccel: false // Whether to use hardware acceleration
			, position: 'absolute' // Element positioning
		};

		//var spinner = new Spinner(opts);

		//$tab = $('.nav-tabs a[href="#tab0"]');

/* 		
		if(edadInicio < 6 || edadInicio > 90) {  //comprueba que no está vacío
			//$tab.tab('show');
			elements['alumno[FechaNacimiento]'].focus();
			alert('La fecha de nacimiento es incorrecta.');
			return false;
		}
		if(edadInicio >= 14 && !validarCIF(elements['alumno[NIF]'].value)) {  // Tiene obligación de tener DNI
			//$tab.tab('show');
			elements['alumno[NIF]'].focus();
			alert('El CIF/DNI/NIE no es correcto. Compruebe que el formato sea X1234567X');
			return false;
		}
 */
		if(elements['alumno[Nombre]'].value.length==0) { //comprueba que no está vacío
			//$tab.tab('show');
			elements['alumno[Nombre]'].focus();
			alert('No has escrito tu nombre');
			return false; //devolvemos el foco
		}
/* 		
		if(elements['alumno[Direccion]'].value.length==0) { //comprueba que no está vacío
			//$tab.tab('show');
			elements['alumno[Direccion]'].focus();
			alert('No has escrito tu Direcci\u00f3n');
			return false;
		}
		if(elements['alumno[Localidad]'].value.length==0) { //comprueba que no está vacío
			//$tab.tab('show');
			elements['alumno[Localidad]'].focus();
			alert('No has escrito tu Localidad');
			return false;
		}
		if(elements['alumno[Provincia]'].value.length==0) { //comprueba que no está vacío
			//$tab.tab('show');
			elements['alumno[Provincia]'].focus();
			alert('No has escrito tu Provincia');
			return false;
		}
		if(!validarCodigoPostal(elements['alumno[CodPostal]'].value)) {
			//$tab.tab('show');
			elements['alumno[CodPostal]'].focus();            //comprueba que sean iguales
			alert('El C\u00f3digo Postal es incorrecto');
			return false;
		}
		if(!validarTelefonoFijo(elements['alumno[TelFijo]'].value) && elements['alumno[TelFijo]'].value.length!=0) {  //comprueba que no está vacío
			//$tab.tab('show');
			elements['alumno[TelFijo]'].focus();
			alert('El numero de tel\u00e9fono fijo no es correcto');
			return false;
		}
*/
		if(elements['alumno[TelMovil]'].value.length>0) {
			if(!validarTelefonoMovil(elements['alumno[TelMovil]'].value)) {  //comprueba que no está vacío
				//$tab.tab('show');
				elements['alumno[TelMovil]'].focus();
				alert('El numero de tel\u00e9fono m\u00f3vil no es correcto');
				return false;
			}
		}
		if(!validarEmail(elements['alumno[email]'].value)) {  //comprueba que no está vacío
			//$tab.tab('show');
			elements['alumno[email]'].focus();
			alert('El email no es correcto');
			return false;
		}

/* 		$tab = $('.nav-tabs a[href="#tab1"]');

		if(elements['alumno[TitularIBAN]'].value.length==0) {  //comprueba que no está vacío
			$tab.tab('show');
			elements['alumno[TitularIBAN]'].focus();
			alert('El Titular de la cuenta no es correcto');
			return false;
		}
		if(!validarCIF(elements['alumno[CIFTitular]'].value)) {  //comprueba que no está vacío
			$tab.tab('show');
			elements['alumno[CIFTitular]'].focus();
			alert('El CIF/NIF del titular no es correcto');
			return false;
		}
		if(!validarIBAN(elements['alumno[IBAN]'].value)) {  //comprueba que no está vacío
			$tab.tab('show');
			elements['alumno[IBAN]'].focus();
			alert('El IBAN no es correcto');
			return false;
		}

		$tab = $('.nav-tabs a[href="#tab3"]');
*/
/*
		if(edadInicio < 18) {  //Menor de edad
			if(elements['alumno[NomTutor]'].value.length==0) { //comprueba que no está vacío
				$tab.tab('show');
				elements['alumno[NomTutor]'].focus();
				alert('El nombre del tutor no puede estar vacio');
				return false;
			}
			if(elements['alumno[TelTutor]'].value.length==0) { //comprueba que no está vacío
				$tab.tab('show');
				elements['alumno[TelTutor]'].focus();
				alert('El tel\u00e9fono del tutor no puede estar vacio');
				return false;
			}
			if(elements['alumno[EmailTutor]'].value.length==0) { //comprueba que no está vacío
				$tab.tab('show');
				elements['alumno[EmailTutor]'].focus();
				alert('El email del tutor no puede estar vacio');
				return false;
			}
		}
 
		//$tab = $('.nav-tabs a[href="#tab2"]');
*/
		if (!matriculaCurso("check")) {
			//$tab.tab('show');
			alert("Al menos debe marcar un curso");
			return false;
		}

		if(!elements['frmAcpNorm'].checked) {  //comprueba que no está vacío
			elements['frmAcpNorm'].focus();
			alert('Debe aceptar las Normas de Funcionamiento');
			return false;
		}
		if(!elements['frmAcpProt'].checked) {  //comprueba que no está vacío
			elements['frmAcpProt'].focus();
			alert('Debe aceptar la Política de Privacidad');
			return false;
		}

		if (confirm("\u00BFEst\u00e1 seguro de querer inscribirse al/a los curso(s) seleccionado(s)?")) {
			//target.style.display='block';
			//elements['alumno[enviar.firstChild.nodeValue="Enviando..]'].";
			//elements['alumno[enviar]'].disabled=true;

	        if (window.XMLHttpRequest) {
	            // code for IE7+, Firefox, Chrome, Opera, Safari
	            xmlhttp = new XMLHttpRequest();
	        } else {
	            // code for IE6, IE5
	            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
	        };

			xmlhttp.onreadystatechange = function() {
	            //if (this.readyState == 4 && this.status == 200) {
					document.getElementById('forminscripcion').innerHTML = this.responseText;
	            //}
	        };

			xmlhttp.onloadstart = function() {
				//width = getActualWidth();
				// On small screens go to article
				//if (width < 601) {location.href="#article";} else {window.scrollTo(0,0);}
				document.getElementById('forminscripcion').innerHTML = "<div class='alert alert-info'>Enviando formulario de inscripción...</div>"
				//spinner.spin(target);
	        };

			xmlhttp.onloadend = function() {
				//spinner.stop();
	        };

			if(typeof(Storage) !== "undefined") {
				localStorage.frmSalvar= (elements['frmSalvar'].checked ? "Si" : "No");
				if (elements['frmSalvar'].checked) {
					localStorage.NIF = elements['alumno[NIF]'].value;
					localStorage.Nombre = elements['alumno[Nombre]'].value;
					localStorage.Direccion = elements['alumno[Direccion]'].value;
					localStorage.Localidad = elements['alumno[Localidad]'].value;
					localStorage.Provincia = elements['alumno[Provincia]'].value;
					localStorage.CodPostal = elements['alumno[CodPostal]'].value;
					localStorage.TelMovil = elements['alumno[TelMovil]'].value;
					localStorage.TelFijo = elements['alumno[TelFijo]'].value;
					localStorage.FechaNacimiento = elements['alumno[FechaNacimiento]'].value;
					localStorage.email= elements['alumno[email]'].value;
					//localStorage.TitularIBAN= elements['alumno[TitularIBAN]'].value;
					//localStorage.CIFTitular= elements['alumno[CIFTitular]'].value;
					//localStorage.IBAN= elements['alumno[IBAN]'].value;
				}
			}

			var formData = new FormData(document.frmInscripcion);
			let action = frmInscripcion.getAttribute('action')
	        xmlhttp.open("POST",action,true);
			xmlhttp.send(formData);
		}
	}
	return false;
}

function matriculaCurso( cOrden, nEdad ) {
	var aTags = document.getElementsByTagName("INPUT");
	var nCount = 0;
	var oTag;

	for (x = 1; x < aTags.length; x++) {
		oTag = aTags[x];
		cNombre = oTag.id;

		if (cNombre.substr(0,7) == "taller_") {
			edadTaller = parseInt(cNombre.match(/_edad_(\d+)/)[1]);
			if (cOrden == "clear") {
				oTag.checked = false;
				oTag.disabled = true;
			} else if (cOrden == "check") {
				if (oTag.checked) nCount++;
			} else if (cOrden == "set") {
				if (edadTaller == nEdad || edadTaller == 3) {
					oTag.disabled = false;
				}
			}
		}
	}

	if (cOrden == "check") {
		return nCount > 0;
	} else {
		return true;
	}
}

function preparaCursos() {
	matriculaCurso("set", 3); //Prepara "Todas las edades"
	matriculaCurso("set", 2); //Prepara "Todas las edades"
	matriculaCurso("set", 4); //Prepara "Todas las edades"
/*	
	with (document.frmInscripcion) {
		if (elements['alumno[FechaNacimiento]'].value.length>0) {
			matriculaCurso("clear");

			var hoy = new Date();
			var anno = hoy.getFullYear() - (hoy.getMonth() >= 6 ? 0 : 1);
			//var edad = calcularEdad(elements['alumno[FechaNacimiento]'].value, (anno + "-10-01"));
			//var annoFinal = hoy.getFullYear() + (hoy.getMonth() >= 6 ? 1 : 0);
			//var edadFinal = calcularEdad(elements['alumno[FechaNacimiento]'].value, (annoFinal + "-05-31"));
 
			if(edad < 6 || edad > 90) {  //comprueba que no está vacío
				alert('La fecha de nacimiento es incorrecta.');
				return false;
			}

			if (validarEdad(edad)) {
				matriculaCurso("set", 3); //Prepara "Todas las edades"
 
 				if (edad >= 6 && edad <= 17) {
 					elements['alumno[NomTutor]'].disabled=false;
					elements['alumno[TelTutor]'].disabled=false;
					elements['alumno[EmailTutor]'].disabled=false;

					if (edad <= 12) {
						matriculaCurso("set", 0)
					} else {
						matriculaCurso("set", 1)
					}

					// Si la edad a final de curso es de del grupo siguiente, le dejo matricularse
					if (edadFinal == 12) {
						matriculaCurso("set", 1)
					}
					if ((edadFinal == 18)) {
						matriculaCurso("set", 2); // Mayores de 18 años
					}
				} else if (edad >= 18) {
					elements['alumno[NomTutor]'].disabled=true;
					elements['alumno[TelTutor]'].disabled=true;
					elements['alumno[EmailTutor]'].disabled=true;

					matriculaCurso("set", 2); // Mayores de 18 años
					matriculaCurso("set", 4); // Mayores de 65 o MR
				}
			}
		}
	}
*/
}

function cargarAlumno() {
	if(typeof(Storage) !== "undefined") {
		with (document.frmInscripcion) {
			if (localStorage.frmSalvar) {
				elements['frmSalvar'].checked = (localStorage.frmSalvar == "Si" ? true : false);
			} else {
				elements['frmSalvar'].checked = true;
			}

			if(elements['alumno[NIF]'].value.length == 0 && elements['frmSalvar'].checked) {
				if (localStorage.NIF) { elements['alumno[NIF]'].value = localStorage.NIF; }
				if (localStorage.Nombre) { elements['alumno[Nombre]'].value = localStorage.Nombre; }
				if (localStorage.Direccion) { elements['alumno[Direccion]'].value = localStorage.Direccion; }
				if (localStorage.Localidad) { elements['alumno[Localidad]'].value = localStorage.Localidad; }
				if (localStorage.Provincia) { elements['alumno[Provincia]'].value = localStorage.Provincia; }
				if (localStorage.CodPostal) { elements['alumno[CodPostal]'].value = localStorage.CodPostal; }
				if (localStorage.TelMovil) { elements['alumno[TelMovil]'].value = localStorage.TelMovil; }
				if (localStorage.TelFijo) { elements['alumno[TelFijo]'].value = localStorage.TelFijo; }
				if (localStorage.FechaNacimiento) { elements['alumno[FechaNacimiento]'].value = localStorage.FechaNacimiento; }
				if (localStorage.email) { elements['alumno[email]'].value = localStorage.email; }
				//if (localStorage.TitularIBAN) { elements['alumno[TitularIBAN]'].value = localStorage.TitularIBAN; }
				//if (localStorage.CIFTitular) { elements['alumno[CIFTitular]'].value = localStorage.CIFTitular; }
				//if (localStorage.IBAN) { elements['alumno[IBAN]'].value = localStorage.IBAN; }
				preparaCursos();
			}
		}
	}
}
