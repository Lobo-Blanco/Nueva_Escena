<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */
class ContactoController extends AppController {
	protected function before_filter() {
        View::template(NULL);
	}

    public function index() {
    }

    public function formulario($asunto = NULL) {
    	$this->asunto = $asunto;
    }

    public function respuesta() {
    	require VENDOR_PATH . "phpmailer/PHPMailerAutoload.php";

		$mail = new PHPMailer();
		$mail->setLanguage("es");
		$mail->CharSet = 'UTF-8';
		$mail->IsHTML(true);

		// Configuro SMPT
		$mail->isSMTP();
		$mail->SMTPOptions = array(
			'ssl' => array(
				'verify_peer' => false,
				'verify_peer_name' => false,
				'allow_self_signed' => true
			)
		);
		
	    $config = Config::read('mail');

		$mail->Host = $config['MailConfig']['Host'];
		$mail->Port = $config['MailConfig']['Port'];
		$mail->SMTPAuth = $config['MailConfig']['SMTPAuth'];
		$mail->Username = $config['MailConfig']['Username'];
		$mail->Password = $config['MailConfig']['Password'];

		if (isset($_POST['frmAsunto'])) {
			$asunto = $_POST['frmAsunto'];
			$emailenvio = $config['Address']['Web'];
		} else {
			$asunto = utf8_decode("Colaboración");
			$emailenvio = $config['Address']['Mail'];
		}
		// Envio inicial a Juanjo
		$mail->setFrom('info@nuevaescenateatro.com', $asunto);
		$mail->addAddress($emailenvio, $asunto);     // Add a recipient

		if (($this->checkEmail = $mail->addReplyTo($_POST['email'], $_POST['frmNombre']))) {
			$mail->Subject = $asunto;
			$mail->Body    = "Nombre: " . $_POST['frmNombre'] . chr(10) . "Email: " . $_POST['email'] . chr(10) . chr(10) . $_POST['frmMensaje'];

			if (($this->mailSend = $mail->send())) {
				$mail->ClearAllRecipients(); // clear all
				$mail->ClearReplyTos();

				// Copia del mensaje al usuario
				$mail->setFrom('info@nuevaescenateatro.com', isset($_POST['frmAsunto']) ? $_POST['frmAsunto'] : utf8_decode('Colaboraciones con Nueva Escena'));
				$mail->addAddress($_POST['email'],$_POST['frmNombre']);     // Add a recipient
				$mail->Subject = 'Mensaje enviado sobre: ' . isset($_POST['frmAsunto']) ? $_POST['frmAsunto'] : utf8_decode("Colaboración");
				$mail->Body    = utf8_decode('Copia del mensaje enviado' . chr(10) . chr(10) . $_POST['frmMensaje']);

				$this->mailCopy = $mail->send();
			}
		}
		unset($mail);
    }
}