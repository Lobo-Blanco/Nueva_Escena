function prueba(cBloque) {
	vpw = $(window).width();
	vph = $(window).height();
 	vpn = $('#' + cBloque).width();
 	vpr = $('#' + cBloque).height();
 	oPos = $('#' + cBloque);
 	xPos = oPos[0].offsetLeft - oPos[0].scrollLeft + oPos[0].clientLeft;
 	yPos = oPos[0].offsetTop - oPos[0].scrollTop + oPos[0].clientTop;
 	vph = $(window).height();
 	//$('#' + cBloque).css({'position': 'absolute'});
 	//$('#' + cBloque).css({'left' : xPos + 'px'});
 	//$('#' + cBloque).css({'top' : yPos + 'px'});
 	//xPos += (el.offsetLeft - el.scrollLeft + el.clientLeft);
    //  yPos += (el.offsetTop - el.scrollTop + el.clientTop);

}

function trim(sDato) {
	for (i=0; i<sDato.length; i++) {
		if (sDato.charAt(i) != " ") {
			sDato = sDato.substring(i, sDato.length);
			break;
		}
	}

	for (i=sDato.length-1; i>=0; i--) {
		if (sDato.charAt(i) != " ") {
			sDato = sDato.substring(0, i+1);
			break;
		}
	}
	return sDato;
}

function getValidated(value, text, field) {
	if (!value) {
		alert(text);
		document.getElementById(field).focus();
	}
}
<!--
/*
Fuente de la informacion:
http://bulma.net/impresion.phtml?nIdNoticia=2248
http://www.trucomania.org/trucomania/truco.cgi?337&esp
http://es.wikipedia.org/wiki/N%C3%BAmero_de_identificaci%C3%B3n_fiscal#C.C3.A1lculo_de_la_letra_del_NIF

A - Sociedades An�nimas
B - Sociedades de responsabilidad limitada
C - Sociedades colectivas
D - Sociedades comanditarias
E - Comunidades de bienes
F - Sociedades cooperativas
G - Asociaciones y otros tipos no definidos
H - Comunidades de propietarios
J - Sociedades civiles, con o sin personalidad jur�dica
K - Espa�oles menores de 14 a�os
L - Espa�oles residentes en el extranjero sin DNI
M - NIF que otorga la Agencia Tributaria a extranjeros que no tienen NIE
N - Entidades extranjeras
P - Corporaciones locales
Q - Organismos aut�nomos
R - Congregaciones e instituciones religiosas
S - Organos de la administraci�n
U - Uniones Temporales de Empresas
V - Otros tipos no definidos en el resto de claves
W - Establecimientos permanentes de entidades no residentes en Espa�a
X - Extranjeros identificados por la Polic�a con un n�mero de identidad de extranjero, NIE, asignado hasta el 15 de julio de 2008
Y - Extranjeros identificados por la Polic�a con un NIE, asignado desde el 16 de julio de 2008 (Orden INT/2058/2008, BOE del 15 de julio )
Z - Letra reservada para cuando se agoten los 'Y' para Extranjeros identificados por la Polic�a con un NIE

La ultima cifra es el d�gito de control, que puede ser o bien un n�mero o bien
una letra, en funci�n del tipo de sociedad.
A las categorias P (Ayuntamientos) y X (Extranjeros) les corresponde una letra
en lugar de un n�mero.

El d�gito de control se calcula con las 7 cifras restantes del CIF (quitando la
primera y la ultima), con el siguiente algoritmo:

- CIF: A58818501
- Quitamos la primera y la ultima cifra:
	5881850
- Sumamos las cifras pares:
	Suma = 8 + 1 + 5 = 14
- Ahora sumamos cada cifra impar multiplicada por dos, y sumamos las cifras del
  resultado:
	5 * 2 = 10 ==> 1 + 0 = 1
	8 * 2 = 16 ==> 1 + 6 = 7
	8 * 2 = 16 ==> 1 + 6 = 7
	0 * 2 = 0 ==> 0
- y volvemos a sumar esos resultados a la suma anterior:
	Suma=Suma+1+7+7+0;
- Al final de este proceso, tenemos que Suma=29, pues bien, nos quedamos con la
  cifra de las unidades (9)
- Restamos esta cifra de las unidades de 10, dándonos un 1, que es el código de
  control para todos los tipos de sociedades exceptuando la X que se verifica
  como un DNI.
- Para las sociedades K, P, Q y S habria que sumar un 64 al digito de control que
  hemos calculado para hallar el ASCII de la letra de control:
	Chr(64+(10-(Suma mod 10)))
*/

/*
 * Tiene que recibir el cif sin espacios ni guiones
 */
function validarCIF(cif) {
    // Si los dos primeros caracteres son alfabéticos, damos por válido el CIF (es extranjero)
    if (/^[a-zA-Z][a-zA-Z]/.test(cif)) {
        return true;
    }

	//Quitamos el primer caracter y el ultimo digito
	var valueCif=cif.substr(1,cif.length-2);

	var suma=0;

	//Sumamos las cifras pares de la cadena
	for(i=1;i<valueCif.length;i=i+2) 	{
		suma=suma+parseInt(valueCif.substr(i,1));
	}

	var suma2=0;

	//Sumamos las cifras impares de la cadena
	for(i=0;i<valueCif.length;i=i+2) 	{
		result=parseInt(valueCif.substr(i,1))*2;
		if(String(result).length==1) 		{
			// Un solo caracter
			suma2=suma2+parseInt(result);
		} else {
			// Dos caracteres. Los sumamos...
			suma2=suma2+parseInt(String(result).substr(0,1))+parseInt(String(result).substr(1,1));
		}
	}

	// Sumamos las dos sumas que hemos realizado
	suma=suma+suma2;

	var unidad=String(suma).substr(1,1)
	unidad=10-parseInt(unidad);

	var primerCaracter=cif.substr(0,1).toUpperCase();

	if(primerCaracter.match(/^[FJKNPQRSUVW]$/)) 	{
		//Empieza por .... Comparamos la ultima letra
		if(String.fromCharCode(64+unidad).toUpperCase()==cif.substr(cif.length-1,1).toUpperCase())
			return true;
	} else if(primerCaracter.match(/^[XYZ]$/)){
		return validarNIE(cif);
	} else if(primerCaracter.match(/^[ABCDEFGHLM]$/)){
		//Se revisa que el ultimo valor coincida con el calculo
		if(unidad==10)
			unidad=0;
		if(cif.substr(cif.length-1,1)==String(unidad))
			return true;
	} else {
		//Se valida como un dni
		return validarDNI(cif);
	}
	return false;
}

/*
 * Tiene que recibir el dni sin espacios ni guiones
 * Esta funcion es llamada
 */
function validarDNI(dni) {
	var lockup = 'TRWAGMYFPDXBNJZSQVHLCKE';
	var valueDni=dni.substr(0,dni.length-1);
	var letra=dni.substr(dni.length-1,1).toUpperCase();

	if(lockup.charAt(valueDni % 23)==letra)
		return true;
	return false;
}

function validarNIE(nie) {
	var primerCaracter=nie.substr(0,1).toUpperCase();
	if(primerCaracter.match(/^[XYZ]$/)) {
		//Se valida como un dni
		if(primerCaracter=="X")
			nie="0"+nie.substr(1);
		else if(primerCaracter=="Y")
			nie="1"+nie.substr(1);
		else if(primerCaracter=="Z")
			nie="2"+nie.substr(1);
	}
	return validarDNI(nie);
}

function validarEmail( email ) {
	expr = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
	return expr.test(email);
}

function validarURL( url ) {
	expr = /^(ht|f)tp(s?)\:\/\/[0-9a-zA-Z]([-.\w]*[0-9a-zA-Z])*(:(0-9)*)*(\/?)([a-zA-Z0-9\-\.\?\,\'\/\\\+&%\$#_]*)?$/;
	return expr.test(url);
}

function validarTelefonoFijo(tel) {
	var test = /^[89]\d{8}$/;
	var telReg = new RegExp(test);
	return telReg.test(tel);
}

function validarTelefonoMovil(tel) {
	var test = /^[67]\d{8}$/;
	var telReg = new RegExp(test);
	return telReg.test(tel);
}

function validarTelefono(tel) {
	var test = /^[6789]\d{8}$/;
	var telReg = new RegExp(test);
	return telReg.test(tel);
}
function validarEdad(edad) {
	var test = /^\d+$/;
	var telReg = new RegExp(test);
	return telReg.test(edad);
}

function validarCodigoPostal(codpostal) {
	var test = /^([1-9]{2}|[0-9][1-9]|[1-9][0-9])[0-9]{3}$/;
	var telReg = new RegExp(test);

	return telReg.test(codpostal);
}

function validarTarjeta(codpostal) {
	var test = /^((67\d{2})|(4\d{3})|(5[1-5]\d{2})|(6011))(-?\s?\d{4}){3}|(3[4,7])\d{2}-?\s?\d{6}-?\s?\d{5}$/;
	var telReg = new RegExp(test);

	return telReg.test(codpostal);
}

function validarFecha(fecha) {
    var patron=new RegExp("^([0-9]{1,2})([\/])([0-9]{1,2})([\/])(19|20)+([0-9]{2})$");

    if(fecha.search(patron)==0) {
        var values=fecha.split("/");

        if(isValidDate(values[0],values[1],values[2])) {
            return true;
        }
    }
    return false;
}

function isValidDate(day,month,year) {
    var dteDate;

    // En javascript, el mes empieza en la posicion 0 y termina en la 11
    //   siendo 0 el mes de enero
    // Por esta razon, tenemos que restar 1 al mes

    month=month-1;

    // Establecemos un objeto Data con los valore recibidos
    // Los parametros son: a�o, mes, dia, hora, minuto y segundos
    // getDate(); devuelve el dia como un entero entre 1 y 31
    // getDay(); devuelve un num del 0 al 6 indicando siel dia es lunes, martes, miercoles ...
    // getHours(); Devuelve la hora
    // getMinutes(); Devuelve los minutos
    // getMonth(); devuelve el mes como un numero de 0 a 11
    // getTime(); Devuelve el tiempo transcurrido en milisegundos desde el 1 de enero de 1970 hasta el momento definido en el objeto date
    // setTime(); Establece una fecha pasandole en milisegundos el valor de esta.
    // getYear(); devuelve el a�o
    // getFullYear(); devuelve el a�o

    dteDate=new Date(year,month,day);

    //Devuelva true o false...

    return ((day==dteDate.getDate()) && (month==dteDate.getMonth()) && (year==dteDate.getFullYear()));
}

/**
 * Esta funci�n calcula la edad de una persona y los meses
 * La fecha la tiene que tener el formato yyyy-mm-dd que es
 * metodo que por defecto lo devuelve el <input type="date">
 */

function calcularEdad(fecha, hoy) {
    if(validarFecha(fecha)==true) {
        // Si la fecha es correcta, calculamos la edad

        var values=fecha.split("/");

        var dia = values[0];
        var mes = values[1];
        var ano = values[2];

        // cogemos los valores actuales

		var fecha_hoy = (typeof hoy !== 'undefined' ? new Date(hoy) : new Date());

        //var fecha_hoy = new Date();
        var ahora_ano = fecha_hoy.getYear();
        var ahora_mes = fecha_hoy.getMonth()+1;
        var ahora_dia = fecha_hoy.getDate();

        // realizamos el calculo

        var edad = (ahora_ano + 1900) - ano;

        if ( ahora_mes < mes ) { edad--; }
        if ((mes == ahora_mes) && (ahora_dia < dia)) { edad--; }
        if (edad > 1900) { edad -= 1900; }

        // calculamos los meses

        var meses=0;

        if(ahora_mes>mes) meses=ahora_mes-mes;
        if(ahora_mes<mes) meses=12-(mes-ahora_mes);
        if(ahora_mes==mes && dia>ahora_dia) meses=11;

        // calculamos los dias

        var dias=0;

        if(ahora_dia>dia) dias=ahora_dia-dia;

        if(ahora_dia<dia) {
            ultimoDiaMes=new Date(ahora_ano, ahora_mes, 0);
            dias=ultimoDiaMes.getDate()-(dia-ahora_dia);
        }

        return edad;
    }else{
        return 0;
    }
}

function validarIBAN(IBAN) {

    //Se pasa a Mayusculas
    IBAN = IBAN.toUpperCase();
    //Se quita los blancos de principio y final.
    IBAN = trim(IBAN);
    IBAN = IBAN.replace(/\s/g, ""); //Y se quita los espacios en blanco dentro de la cadena

    var letra1,letra2,num1,num2;
    var isbanaux;
    var numeroSustitucion;
    //La longitud debe ser siempre de 24 caracteres
    if (IBAN.length != 24) {
        return false;
    }

    // Se coge las primeras dos letras y se pasan a n�meros
    letra1 = IBAN.substring(0, 1);
    letra2 = IBAN.substring(1, 2);
    num1 = getnumIBAN(letra1);
    num2 = getnumIBAN(letra2);
    //Se sustituye las letras por n�meros.
    isbanaux = String(num1) + String(num2) + IBAN.substring(2);
    // Se mueve los 6 primeros caracteres al final de la cadena.
    isbanaux = isbanaux.substring(6) + isbanaux.substring(0,6);

    //Se calcula el resto, llamando a la funci�n modulo97, definida m�s abajo
    resto = modulo97(isbanaux);
    if (resto == 1){
        return true;
    }else{
        return false;
    }
}

function modulo97(iban) {
    var parts = Math.ceil(iban.length/7);
    var remainer = "";

    for (var i = 1; i <= parts; i++) {
        remainer = String(parseFloat(remainer+iban.substr((i-1)*7, 7))%97);
    }

    return remainer;
}

function getnumIBAN(letra) {
    ls_letras = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    return ls_letras.search(letra) + 10;
}