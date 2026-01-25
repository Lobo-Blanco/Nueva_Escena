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
 * @package    Config
 *
 * @copyright  Copyright (c) 2005 - 2020 KumbiaPHP Team (http://www.kumbiaphp.com)
 * @license    https://github.com/KumbiaPHP/KumbiaPHP/blob/master/LICENSE   New BSD License
 */

/**
 * Configuración de Email /app/config/email.php
 */
return [
    'Server' => [
        'Host' => 'mail.nuevaescenateatro.com',
        'Port' => 587,
        'Username' => 'auto@nuevaescenateatro.com',
        'Password' => 'UqUqYEpu3qVfAK',
        'CharSet' => 'UTF-8',
        'isHTML' => true,
        'SMTPAuth' => true,
        'SMTPSecure' => 'tls',
        "SMTPOptions" =>[
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]],
        'SMTPDebug' => 0, // 0 = off, 1 = client messages, 2 = client and server messages
    ],
    "Adminis" => [
        'from_email' => "info@nuevaescenateatro.com", //'juanjosevero@hotmail.com',
        'from_name' => 'Administrador de Nueva Escena Teatro'
    ],
    "WebMaster" => [
        'from_email' => "nacor.blanco@gmail.com",
        'from_name' => 'Webmaster de Nueva Escena Teatro'
    ],
    "Director" => [
        'from_email' => "juanjosevero@hotmail.com",
        'from_name' => 'Director de Nueva Escena Teatro'
    ]
];