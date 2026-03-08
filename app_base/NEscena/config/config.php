<?php
/**
 * KumbiaPHP Web Framework
 * Parámetros de configuracion de la aplicacion
 */
return [
    'application' => [
        /**
         * name: es el nombre de la aplicacion
         */
        'name' => 'Compañía de Teatro Nueva Escena',
        /**
         * database: base de datos a utilizar
         */
        'database' => 'production',
        /**
         * dbdate: formato de fecha por defecto de la aplicacion
         */
        'dbdate' => 'YYYY-MM-DD',
        /**
         * debug: muestra los errores en pantalla (On/off)
         */
        'debug' => 'On',
        /**
         * log_exceptions: muestra las excepciones en pantalla (On/off)
         */
        'log_exceptions' => 'On',
        /**
         * cache_template: descomentar para habilitar cache de template
         */
        //'cache_template' => 'On',
        /**
         * cache_driver: driver para la cache (file, sqlite, memsqlite)
         */
        'cache_driver' => 'file',
        /**
         * metadata_lifetime: tiempo de vida de la metadata en cache
         */
        'metadata_lifetime' => '+1 year',
        /**
         * namespace_auth: espacio de nombres por defecto para Auth
         */
        'namespace_auth' => 'default',
        /**
         * routes: descomentar para activar routes en routes.php
         */
        'routes' => '1',
    ],
    /**
     * mail: Datos para el correo, debug: 0 = off, 1 = client messages, 2 = client and server messages
     */
    'mail' => [
        'host' => 'mail.nuevaescenateatro.com',
        'port' => 465,
        'username' => 'auto@nuevaescenateatro.com',
        'password' => 'UqUqYEpu3qVfAK',
        'from_email' => 'director@nuevaescenateatro.com',
        'from_name' => 'Dirección de Nueva Escena',
        'smtp_auth' => true,
        'smtp_secure' => 'ssl',
        'charset' => 'UTF-8',
        'is_html' => true,
        'debug' => 0
    ],
    'director' => [
            "juanjosevero@hotmail.com" => "Juan José Severo"
        ],
    'webmaster' => [
            "nacor.blanco@gmail.com" => "Nacor Manuel Blanco López"
        ]
];
