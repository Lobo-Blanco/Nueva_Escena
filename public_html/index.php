<?php
/**
 * KumbiaPHP web & app Framework.
 *
 * LICENSE
 *
 * This source file is subject to the new BSD license that is bundled
 * with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://wiki.kumbiaphp.com/Licencia
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@kumbiaphp.com so we can send you a copy immediately.
 *
 * @copyright  Copyright (c) 2005 - 2018 Kumbia Team (http://www.kumbiaphp.com)
 * @license    http://wiki.kumbiaphp.com/Licencia     New BSD License
 */

/**
 * Esta sección prepara el entorno
 * Todo esto se puede hacer desde la configuración del
 * Servidor/PHP, en caso de no poder usarlo desde ahí
 * Puedes descomentar  estas lineas.
 */

//*Locale*
//setlocale(LC_ALL, 'es_ES');

//*Timezone*
//ini_set('date.timezone', 'America/New_York');

/**
 * @TODO
 * REVISAR ESTA SECCIÓN
 */
const APP_CHARSET = 'UTF-8';

/*
 * Indicar si la aplicacion se encuentra en producción
 * directamente desde el index.php
 *
 * ¡¡¡ ADVERTENCIA !!!
 * Cuando se efectua el cambio de production=false, a production=true, es necesario eliminar
 * el contenido del directorio de cache de la aplicación para que se renueve
 * la metadata (/app/tmp/cache/*)
 */
const PRODUCTION = False;

/*
 * Descomentar para mostrar los errores
 */
error_reporting(E_ALL ^ E_STRICT);ini_set('display_errors', 'Off');

/*
 * Define el APP_PATH
 *
 * APP_PATH:
 * - Ruta al directorio de la aplicación (por defecto la ruta al directorio app)
 * - Esta ruta se utiliza para cargar los archivos de la aplicacion
 * - En producción, es recomendable ponerla manual usando const
 */
//define('APP_PATH', dirname(__DIR__).'/app/');
const APP_PATH = '/home/o2b4bzhre8e9/app_base/NEscena/';
ini_set('session.save_path', APP_PATH . "temp/");

/*
 * Define el CORE_PATH
 *
 * CORE_PATH:
 * - Ruta al directorio que contiene el núcleo de Kumbia (por defecto la ruta al directorio core)
 * - En producción, es recomendable ponerla manual usando const
 */
//define('CORE_PATH', dirname(dirname(APP_PATH)).'../KumbiaCore/');
const CORE_PATH = '/home/o2b4bzhre8e9/kumbia/core/';

//define('VENDOR_PATH', dirname(dirname(APP_PATH)).'../KumbiaVendor/');
const VENDOR_PATH = '/home/o2b4bzhre8e9/kumbia/vendor/';
/*
 * Define el PUBLIC_PATH.
 *
 * PUBLIC_PATH:
 * - Path para genera la Url en los links a acciones y controladores
 * - Esta ruta la utiliza Kumbia como base para generar las Urls para acceder de lado de
 *   cliente (con el navegador web) y es relativa al DOCUMENT_ROOT del servidor web
 *
 *  EN PRODUCCION ESTA CONSTANTE DEBERÝA SER ESTABLECIDA MANUALMENTE
 */
//define('PUBLIC_PATH', substr($_SERVER['SCRIPT_NAME'], 0, -9)); // - index.php string[9]
//const PUBLIC_PATH = '/home/o2b4bzhre8e9/public_html/test/';
/**
 * En producción descomentar las 3 lineas de arriba y usar const
 * '/'          en el root del dominio, recomendado
 * '/carpeta/'  en una carpeta o varias
 * 'https://www.midominio.com/'  usando dominio.
 */
const PUBLIC_PATH = 'https://www.nuevaescenateatro.com/';

/**
 * Define el FILE_PATH
 *
 * FILE_PATH:
 * - Path para genera el directorio local de ficheros
 * - Esta ruta la utiliza Kumbia como base para generar el path para acceder de lado de
 *   servidor y es absoluto al DOCUMENT_ROOT del servidor web
 *
 *  EN PRODUCCION ESTA CONSTANTE DEBERÝA SER ESTABLECIDA MANUALMENTE
 */
//define('FILE_PATH', "/home/o2b4bzhre8e9/public_html/");
const FILE_PATH = '/home/o2b4bzhre8e9/public_html/';
ini_set("upload_tmp_dir", FILE_PATH . "temp/");

/**
 * Obtiene la url usando PATH_INFO.
 */
//$url = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '/';

/**
 * Obtiene la url usando $_GET['_url']
 * Cambiar también en el .htaccess.
 */
$url = isset($_GET['_url']) ? $_GET['_url'] : '/';

/**
 * Carga el gestor de arranque
 * Por defecto el bootstrap del core.
 *
 * @see Bootstrap
 */
//require APP_PATH . 'libs/bootstrap.php'; //bootstrap de app
require CORE_PATH.'kumbia/bootstrap.php'; //bootstrap del core
