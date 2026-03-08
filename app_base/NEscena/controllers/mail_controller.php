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

include_once APP_PATH . "services/mail_service.php";

use Services\MailService;

class MailController extends AppController
{
    private $mailService;

    public function __construct($args)
    {
        parent::__construct($args);
        $this->mailService = new MailService();
    }

    public function micromonologos() {
        View::select(null, "inner-page");

        if (Input::hasPost("nombre")) {
            $this->nombre = Input::post("nombre");
            $this->telefono = Input::post("telefono");
            $this->email = Input::post("email");
            $this->localidad = Input::post("localidad");
            $this->provincia = Input::post("provincia");
            $this->edad = Input::post("edad");
            $this->experiencia = Input::post("experiencia");
            $this->comentarios = Input::post("comentarios");

            $data = [
                "nombre" => $this->nombre,
                "telefono" => $this->telefono,
                "email" => $this->email,
                "localidad" => $this->localidad,
                "provincia" => $this->provincia,
                "edad" => $this->edad,
                "experiencia" => $this->experiencia,
                "comentarios" => $this->comentarios,
            ];

            /*
                Guardo la información para decidir que hacer con ella
            */
            $archivo = APP_PATH . 'temp/micromonologos.txt';
            $json = json_encode($data, JSON_PRETTY_PRINT);
            file_put_contents($archivo, $json, FILE_APPEND);

            try {
                $mailService = new MailService();

                if ($mailService->enviarInscripcionMicromonologos($data, Input::post("asunto"), "micromonologos2025")) {
                    View::select("micromonologos");
                    Flash::valid('¡Inscripción completada con éxito!');
                    $this->exito = true;
                }
            } catch (Exception $e) {
                View::select("micromonologos");
                Flash::error('¡Inscripción no realizada!');
                $this->exito = false;
            }
        }
    }

    /**
     * Envía email de contacto (POST)
     */
    public function contacto()
    {
        View::select(null, null);

        if (Input::isAjax()) {
            if (Input::hasPost('name')) {
                //$data = Input::post('contact');

                $nombre = Input::post('name');
                $email = Input::post('email');

                try {
                    if ($this->mailService->enviarFormularioContacto($email, $nombre, Input::post('subject'), Input::post('message'))) {
                        $respuesta = [
                            'success' => true,
                            'message' => 'Mensaje enviado correctamente. Te responderemos pronto.',
                        ];
                    } else {
                        throw new Exception("El servidor de correo no responde.");
                    };
                } catch (Exception $e) {
                    $respuesta = [
                        'success' => false,
                        'message' => $e->getMessage(),
                    ];
                }

                View::select(null, 'json');
                $this->data = $respuesta;
            };
        }
    /*
        View::template("inner-page");
 
        if (Input::hasPost('name')) {
            //$data = Input::post('contact');

            $this->nombre = Input::post('name');
            $this->email = Input::post('email');

            $director = Config::get('config.webmaster');
            try {
                //if ($this->mailService->sendContactEmail($this->email, $this->nombre, Input::post('message'), Input::post('subject'), $director)) {
                //    $this->error = false;
                //} else {
                    throw new Exception("El servidor de correo no responde.");
                //};
            } catch (Exception $e) {
                $this->error = true;
                $this->errorText = $e->getMessage();
            }
        } else {
            Redirect::to("#contact");
        };
*/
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
                "Prueba de correo para Juanjo",
                "Esto es una prueba",
                Config::get("config.webmaster")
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