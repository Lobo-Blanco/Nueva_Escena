function clearContacto () {
	campo = $("#frmNombre");
	campo.removeClass("is-invalid is-valid");
	campo.val('');
	campo.removeClass("is-invalid is-valid");
	campo = $("#email");
	campo.val('');
	campo.removeClass("is-invalid is-valid");
	campo = $("#frmAsunto");
	campo.val('');
	campo.removeClass("is-invalid is-valid");
	campo = $("#frmMensaje");
	campo.val('');
	campo.removeClass("is-invalid is-valid");
}

function validarContacto() {
	firstError = null;

	campo = $("#frmNombre");

	if(campo.val().length==0) { //comprueba que no está vacío
		campo.addClass("is-invalid");
		if (firstError === null) {
			alert('No has escrito tu nombre');
			firstError = campo;
		}
	} else {campo.addClass("is-valid");}

	campo = $("#email");

	if(!validarEmail(campo.val())) {  //comprueba que sea válido
		campo.addClass("is-invalid");
		if (firstError === null) {
			alert('El email no es correcto');
			firstError = campo;
		}
	} else {campo.addClass("is-valid");}

	campo = $("#frmAsunto");

	if(campo.val().length==0) { //comprueba que no está vacío
		campo.addClass("is-invalid");
		if (firstError === null) {
			alert('No has escrito el asunto');
			firstError = campo;
		}
	} else {campo.addClass("is-valid");}

	campo = $("#frmMensaje");

	if(campo.val().length==0) { //comprueba que no está vacío
		campo.addClass("is-invalid");
		if (firstError === null) {
			alert('No has escrito el mensaje');
			firstError = campo;
		}
	} else {campo.addClass("is-valid");}

	if (firstError !== null) {
		firstError.focus();
		return false; //devolvemos el foco
	}

	if (confirm("\u00BFEnviar correo electr\u00f3nico?")) {
		with (frmDatos) {
			//enviar".value"="Enviando...";
			enviar.disabled=true;
			reset.disabled=true;
		};

		if(typeof(Storage) !== "undefined" && $("#frmDatos").length>0) {
			localStorage.frmNombre= $("#frmNombre").val();
			localStorage.email = $("#email").val();
			if($("#frmTelefono").length>0){
				localStorage.frmTelMovil = $("#frmTelefono").val();
			}
		}

		loadModal("/contacto/respuesta", $("#frmDatos").serialize());
	}

	return false;
}

function cargarContacto() {
	if(typeof(Storage) !== "undefined" && $("#frmDatos").length>0) {
		if($("#frmNombre").val().length==0) {
			if (localStorage.frmNombre) { $("#frmNombre").val(localStorage.frmNombre); }
			if (localStorage.email) { $("#email").val(localStorage.email); }
			if($("#frmTelefono").length>0){
				if (localStorage.frmTelMovil) { $("#frmTelefono").val(localStorage.frmTelMovil); }
			}
		}
	}
}
