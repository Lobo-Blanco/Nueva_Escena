<?php
namespace Libs;

/**
 * MailRepository - Patrón Repository para manejar operaciones de email
 */

require VENDOR_PATH . "autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Logger;

class MailRepository
{
    private $mailer;
    private $config;

    public function __construct()
    {
        $this->config = \Config::get('config.mail');
        $this->initializeMailer();
    }

    private function initializeMailer()
    {
        $this->mailer = new PHPMailer(true);
        
        // Configuración del servidor
        $this->mailer->isSMTP();
        $this->mailer->Host = $this->config['host'];
        $this->mailer->SMTPAuth = $this->config['smtp_auth'];
        $this->mailer->Username = $this->config['username'];
        $this->mailer->Password = $this->config['password'];
        $this->mailer->SMTPSecure = $this->config['smtp_secure'];
        $this->mailer->Port = $this->config['port'];
        
        // Configuración general
        $this->mailer->setFrom($this->config['from_email'], $this->config['from_name']);
        $this->mailer->isHTML($this->config['is_html']);
        $this->mailer->CharSet = $this->config['charset'];
        
        // Debug
        $this->mailer->SMTPDebug = $this->config['debug'];
    }

    /**
     * Envía un email
     */
    public function sendEmail($to, $subject, $body, $attachments = [], $cc = [], $bcc = [])
    {
        try {
            // Limpiar destinatarios anteriores
            $this->mailer->ClearAllRecipients(); // clear all
		    $this->mailer->ClearReplyTos();
            $this->mailer->clearAddresses();
            $this->mailer->clearCCs();
            $this->mailer->clearBCCs();
            $this->mailer->clearAttachments();

            // Destinatarios
            if (is_array($to)) {
                foreach ($to as $email => $name) {
                    $this->mailer->addAddress($email, $name);
                }
            } else {
                $this->mailer->addAddress($to);
            }

            // CC
            foreach ($cc as $email => $name) {
                $this->mailer->addCC($email, $name);
            }

            // BCC
            foreach ($bcc as $email => $name) {
                $this->mailer->addBCC($email, $name);
            }

            // Adjuntos 
            foreach ($attachments as $attachment) {
                if (is_array($attachment)) {
                    $this->mailer->addAttachment($attachment['path'], $attachment['name']);
                } else {
                    $this->mailer->addAttachment($attachment);
                }
            }

            // Contenido del email
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            return $this->mailer->send();
            
        } catch (Exception $e) {
            throw new Exception("Error al enviar email: " . $this->mailer->ErrorInfo);
        }
    }

    /**
     * Envía email con template
     */
    public function sendTemplateEmail($to, $subject, $template, $data = [], $attachments = [], $cc = [], $bcc = [])
    {
        $body = $this->renderTemplate($template, $data);
        return $this->sendEmail($to, $subject, $body, $attachments, $cc, $bcc);
    }

    /**
     * Renderiza template de email
     */
    private function renderTemplate($template, $data)
    {
        extract($data);
        ob_start();
        include APP_PATH . "views/emails/{$template}.phtml";
        return ob_get_clean();
    }
}
