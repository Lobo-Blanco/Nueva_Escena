<?php
namespace Services;

require_once APP_PATH . "libs/mail_repository.php";
require_once CORE_PATH . "kumbia/config.php";

use Config;
use libs\MailRepository;

/**
 * MailService - Capa de servicio para operaciones de email
 */
class MailService
{
    private $mailRepository;
    private $director;
    private $webmaster;

    public function __construct()
    {
        $this->mailRepository = new MailRepository();

        $this->webmaster = Config::get('config.webmaster'); 
        $this->director = [Config::get("config.mail.from_email") => Config::get("config.mail.from_name")];
        //$this->director = Config::get('config.director'); 

        //$this->director = $this->webmaster;  // para pruebas
    }

    /**
     * Envía email de registro de micromonólogos
     */
    public function enviarInscripcionMicromonologos($data, $subject, $template) {
        $to = [$data['email'] => $data['nombre']];

        if ($this->sendTemplateMessage($to, $subject, $template, $data)) {
            $to = $this->director;

            if ($this->sendTemplateMessage($to, $subject, $template, $data)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Envía email de contacto
     */
    public function enviarFormularioContacto($email, $nombre, $message, $subject)
    {
        $body = "
            <h2>Mensaje enviado sobre {$subject} el " . date('d/m/Y') . "</h2>
            <p><strong>Nombre:</strong> {$nombre}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Mensaje:</strong></p>
            <p>{$message}</p>
        ";

        if ($this->mailRepository->sendEmail([$email => $nombre], $message, $body)) {
            if ($this->mailRepository->sendEmail($this->webmaster, $message, $body)) {
                return true;
            }
        }

        return false;
    }

    public function enviarInscripcion($alumno, $pdfFile, $anno) {
        $to = [$alumno->email => $alumno->nombre];
        $subject = 'Ficha Curso ' . $anno . '-' . sprintf('%02u',$anno + 1);
        $body = "Nueva Inscripción en la página web de Nueva Escena.\n\n" .
		        "Alumno: " . $alumno->Nombre . "\nEmail " . $alumno->email . "\n";

        if ($this->sendEmailWithAttachments($to, $subject, $body, [["path" => $pdfFile, "name" => "InscripcionNuevaEscena$anno.pdf"]])) {
            $to = $this->director;    
            $body = "Copia del correo enviado al alumno:\n\n" . "Nueva Inscripción en la página web de Nueva Escena.\n\n" .
		            "Alumno: " . $alumno->Nombre . "\nEmail " . $alumno->email . "\n";

            if ($this->sendEmailWithAttachments($to, $subject, $body, [["path" => $pdfFile, "name" => "InscripcionNuevaEscena$anno.pdf"]])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Envía email de bienvenida
     */
    public function sendWelcomeEmail($userEmail, $usernombre)
    {
        $data = [
            'nombre' => $usernombre,
            'welcome_date' => date('d/m/Y')
        ];

        return $this->mailRepository->sendTemplateEmail(
            $userEmail,
            'Bienvenido a Nuestra Plataforma',
            'welcome',
            $data
        );
    }

    /**
     * Envía email de recuperación de contraseña
     */
    public function sendPasswordResetEmail($userEmail, $resetToken)
    {
        $data = [
            'reset_link' => PUBlIC_PATH . 'auth/reset/' . $resetToken
        ];

        return $this->mailRepository->sendTemplateEmail(
            $userEmail,
            'Recuperación de Contraseña',
            'password_reset',
            $data
        );
    }

    public function sendMessage($user, $subject, $body, $attachments = [], $cc = [], $bcc = [])
    {
        return $this->mailRepository->sendEmail($user, $subject, $body, $attachments, $cc, $bcc);
    }

    public function sendTemplateMessage($to, $subject, $template, $data = [], $attachments = [], $cc = [], $bcc = []) {
        return $this->mailRepository->sendTemplateEmail(
            $to,
            $subject,
            $template,
            $data,
            $attachments,
            $cc,
            $bcc
        );
    }
    
    /**
     * Envía email con adjuntos
     */
    public function sendEmailWithAttachments($to, $subject, $body, $attachments = [], $cc = [], $bcc = [])
    {
        return $this->mailRepository->sendEmail($to, $subject, $body, $attachments, $cc, $bcc);
    }
}
