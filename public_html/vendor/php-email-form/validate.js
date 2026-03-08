/**
* PHP Email Form Validation - v3.1
* URL: https://bootstrapmade.com/php-email-form/
* Author: BootstrapMade.com
*/
(function () {
  "use strict";

  let forms = document.querySelectorAll('.php-email-form');

  forms.forEach( function(e) {
    e.addEventListener('submit', function(event) {
      event.preventDefault();

      let thisForm = this;
      let action = thisForm.getAttribute('action');

      thisForm.querySelector('.loading').classList.add('d-block');
      thisForm.querySelector('.error-message').classList.remove('d-block');
      thisForm.querySelector('.sent-message').classList.remove('d-block');

      let formData = new FormData( thisForm );

      php_email_form_submit(thisForm, action, formData);
    });
  });

  function php_email_form_submit(thisForm, action, formData) {
    // Configurar timeout para 20 segundos
    let autoHideTimeout = setTimeout(() => {
      hideAllMessages(thisForm);
    }, 20000);
    
    fetch(action, {
      method: 'POST',
      body: formData,
      headers: {'X-Requested-With': 'XMLHttpRequest'}
    })
    .then(response => {
      if( response.ok ) {
        return response.json()
      } else {
        throw new Error(`${response.status} ${response.statusText} ${response.url}`); 
      }
    })
    .then(data => {
      clearTimeout(autoHideTimeout);
      thisForm.querySelector('.loading').classList.remove('d-block');
      
      // NUEVO: Procesar respuesta en formato array/objeto
      if (data && typeof data === 'object') {
        if (data.success === true || data.success === "true" || data.success === 1) {
          // Éxito
          thisForm.querySelector('.sent-message').innerHTML = data.message || "Mensaje enviado con éxito";
          thisForm.querySelector('.sent-message').classList.add('d-block');
          thisForm.reset();
        } else {
          // Error
          thisForm.querySelector('.error-message').innerHTML = data.message || "Error al enviar el mensaje";
          thisForm.querySelector('.error-message').classList.add('d-block');
        }
      } else {
        // Fallback para respuestas antiguas
        handleLegacyResponse(thisForm, data);
      }
      
      // Programar ocultamiento después de 20 segundos
      setTimeout(() => {
        hideAllMessages(thisForm);
      }, 20000);
    })
    .catch((error) => {
      clearTimeout(autoHideTimeout);
      displayError(thisForm, error);
      
      // Programar ocultamiento después de 20 segundos
      setTimeout(() => {
        hideAllMessages(thisForm);
      }, 20000);
    });
  }

  function hideAllMessages(thisForm) {
    thisForm.querySelector('.loading').classList.remove('d-block');
    thisForm.querySelector('.error-message').classList.remove('d-block');
    thisForm.querySelector('.sent-message').classList.remove('d-block');
  }

  // Función para manejar respuestas antiguas (compatibilidad)
  function handleLegacyResponse(thisForm, data) {
    if (data == "02" || data.trim() == "") {
      displayError(thisForm, "Mensaje NO Enviado");
    } else {
      if (data == "00") {
        thisForm.querySelector('.sent-message').classList.add('d-block');
      } else if (data == "01") {
        displayError(thisForm, "Mensaje Enviado SIN copia a su correo");
      }
      thisForm.reset();
    }
  }

  function displayError(thisForm, error) {
    thisForm.querySelector('.loading').classList.remove('d-block');
    thisForm.querySelector('.error-message').innerHTML = error;
    thisForm.querySelector('.error-message').classList.add('d-block');
  }
})();
