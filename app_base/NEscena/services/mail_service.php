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
 * MailService - Capa de servicio para operaciones de email /app/libs
 */

include APP_PATH . "services/mail_repository.php";

class MailService
{
    private $mailRepository;

    public function __construct()
    {
        $this->mailRepository = new MailRepository();
    }

    /**
     * Envía email de bienvenida
     */
    public function sendWelcomeEmail($userEmail, $userName)
    {
        $data = [
            'name' => $userName,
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
            'reset_link' => APP_PATH . 'auth/reset/' . $resetToken
        ];

        return $this->mailRepository->sendTemplateEmail(
            $userEmail,
            'Recuperación de Contraseña',
            'password_reset',
            $data
        );
    }

    /**
     * Envía email de contacto
     */
    public function sendContactEmail($from, $name, $message)
    {
        $body = "
            <h2>Nuevo mensaje de contacto</h2>
            <p><strong>Nombre:</strong> {$name}</p>
            <p><strong>Email:</strong> {$from}</p>
            <p><strong>Mensaje:</strong></p>
            <p>{$message}</p>
        ";

        return $this->mailRepository->sendEmail(
            Config::read('email')["Director"]['from_email'],
            'Nuevo mensaje de contacto - ' . date('d/m/Y H:i'),
            $body
        );
    }

    /**
     * Envía email con adjuntos
     */
    public function sendEmailWithAttachments($to, $subject, $body, $attachments)
    {
        return $this->mailRepository->sendEmail($to, $subject, $body, $attachments);
    }
}