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
 * @package    Libs
 *
 * @copyright  Copyright (c) 2005 - 2020 KumbiaPHP Team (http://www.kumbiaphp.com)
 * @license    https://github.com/KumbiaPHP/KumbiaPHP/blob/master/LICENSE   New BSD License
 */

/**
 * MailRepository - Patrón Repository para manejar operaciones de email /app/libs
 */

require VENDOR_PATH . "autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class MailRepository
{
    private $mailer;
    private $config;

    public function __construct()
    {
        $this->config = Config::read('email');
        $this->initializeMailer();
    }

    private function initializeMailer()
    {
        $this->mailer = new PHPMailer();
        
        // Configuración del servidor
        $this->mailer->isSMTP();
        $this->mailer->Host = $this->config["Server"]['Host'];
        $this->mailer->Port = $this->config["Server"]['Port'];
        $this->mailer->SMTPAuth = $this->config["Server"]['SMTPAuth'];
        //$this->mailer->SMTPSecure = $this->config["Server"]['SMTPSecure'];
        $this->mailer->SMTPOptions = $this->config["Server"]['SMTPOptions'];
        $this->mailer->Username = $this->config["Server"]['Username'];
        $this->mailer->Password = $this->config["Server"]['Password'];
        
        // Debug
        $this->mailer->SMTPDebug = $this->config["Server"]['SMTPDebug'];

        // Configuración general
        $this->mailer->setFrom($this->config["Adminis"]['from_email'], $this->config["Adminis"]['from_name']);
        $this->mailer->isHTML($this->config["Server"]['isHTML']);
        $this->mailer->CharSet = $this->config["Server"]['CharSet'];

        $this->mailer->SMTPDebug = 3;
        $this->mailer->Debugoutput = function($str, $level) { Logger::log("MAIL", "SMTP debug level $level; message: $str", "mail.txt"); };


        /// Si lo consigo, sería ideal
        //foreach ($this->config["Server"] as $campo => $valor) {
            //if (property_exists($this->mailer, $campo)) {
            //   $this->mailer->$campo = $valor;
            // } else {
            //    $this->error = "El campo $campo no pertenece al objeto mailer";
            //}
        //}
    }

    /**
     * Envía un email
     */
    public function sendEmail($to, $subject, $body, $attachments = [], $cc = [], $bcc = [])
    {
        try {
            // Evitemos el error de SMTP 421
            usleep(500000);
            
            // Limpiar destinatarios anteriores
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
    public function sendTemplateEmail($to, $subject, $template, $data = [], $attachments = [])
    {
        $body = $this->renderTemplate($template, $data);
        return $this->sendEmail($to, $subject, $body, $attachments);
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