<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */
class CorreoController extends AppController
{
    public function contacto()
    {
        $mail = new mail();
    	$mail->start();

        $mail->Subject = 'Mensaje enviado sobre: ' . $_POST['message'];
        $mail->Body = "Nombre: " . $_POST['name'] . chr(10) . "Email: " . $_POST['email'] . chr(10) . chr(10) . $_POST['subject'];

        // Envio inicial a Juanjo
		$mail->ToAdmin($_POST['email'],$_POST['name']);

        $data = "02";
        if ($mail->send()) {
            $data = "01";

            // Copia del mensaje al usuario
            $mail->Subject = 'Mensaje enviado sobre: ' . $_POST['subject'];
            $mail->Body    = utf8_decode('Copia del mensaje enviado' . chr(10) . chr(10) . $_POST['message']);

            $mail->ToUser($_POST['email'],$_POST['name']);

            if ($mail->send()) {
                $data = "00";
            };
        }
		unset($mail);
        echo $data;
        View::select(null,null);
    }
}
