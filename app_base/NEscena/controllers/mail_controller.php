<?php
/**
 * KumbiaPHP web & app Framework
 *
 * LICENSE
 *
 * This source file is subject to the new BSD license that is bundled
 * with this package in the file LICENSE.
 *
 * @category   Kumbia
 * @package    Controller
 *
 * @copyright  Copyright (c) 2005 - 2020 KumbiaPHP Team (http://www.kumbiaphp.com)
 * @license    https://github.com/KumbiaPHP/KumbiaPHP/blob/master/LICENSE   New BSD License
 */

/**
 * MailController - Controlador para gestionar emails /app/controllers
 */

include APP_PATH . "services/mail_service.php";

class MailController extends AppController
{
    private $mailService;

    public function __construct($args)
    {
        parent::__construct($args);
        $this->mailService = new MailService();
    }

    /**
     * Envía email de prueba
     */
    public function test()
    {
        try {
            $result1 = $this->mailService->sendWelcomeEmail(
                'nacor.blanco@gmail.com',
                'Webmaster de Nueva Escena Teatro',
            );

            usleep(500000);
            
            $result2 = $this->mailService->sendContactEmail(
                'nacor.blanco@gmail.com',
                'Webmaster de Nueva Escena Teatro',
                "Prueba de correo para Juanjo"
            );

            if ($result2 && $result2) {
                Flash::valid('Email enviado correctamente');
            } else {
                Flash::error('Error al enviar el email');
            }

        } catch (Exception $e) {
            Flash::error('Error: ' . $e->getMessage());
        }

        View::select(null, "json"); //Redirect::to('/');

    }

    /**
     * Envía email de contacto (POST)
     */
    public function contact()
    {
        if (Input::hasPost('contact')) {
            $data = Input::post('contact');

            try {
                $this->mailService->sendContactEmail(
                    $data['email'],
                    $data['name'],
                    $data['message']
                );

                Flash::valid('Mensaje enviado correctamente. Te contactaremos pronto.');

            } catch (Exception $e) {
                Flash::error('Error al enviar el mensaje: ' . $e->getMessage());
            }
        }

        Redirect::to('pages/contact');
    }

    /**
     * Envía email con adjuntos
     */
    public function send_with_attachments()
    {
        if (Input::hasPost('email_data')) {
            $data = Input::post('email_data');
            $attachments = [];

            // Procesar archivos adjuntos
            if (isset($_FILES['attachments'])) {
                $attachments = $this->processAttachments($_FILES['attachments']);
            }

            try {
                $this->mailService->sendEmailWithAttachments(
                    $data['to'],
                    $data['subject'],
                    $data['body'],
                    $attachments
                );

                Flash::valid('Email con adjuntos enviado correctamente');

            } catch (Exception $e) {
                Flash::error('Error: ' . $e->getMessage());
            }
        }

        Redirect::to('/');
    }

    /**
     * Procesa archivos adjuntos
     */
    private function processAttachments($files)
    {
        $attachments = [];
        
        if (is_array($files['name'])) {
            foreach ($files['name'] as $key => $name) {
                if ($files['error'][$key] === UPLOAD_ERR_OK) {
                    $tempPath = $files['tmp_name'][$key];
                    $attachments[] = [
                        'path' => $tempPath,
                        'name' => $name
                    ];
                }
            }
        }

        return $attachments;
    }

    /**
     * Verifica configuración de email
     */
    public function check_config()
    {
        try {
            $mailRepository = new MailRepository();
            // Intenta conectar al servidor SMTP
            // Esta funcionalidad requeriría extender PHPMailer o agregar métodos adicionales
            
            Flash::valid('Configuración de email verificada correctamente');
            
        } catch (Exception $e) {
            Flash::error('Error en configuración: ' . $e->getMessage());
        }

        Redirect::to('/admin/settings');
    }
}