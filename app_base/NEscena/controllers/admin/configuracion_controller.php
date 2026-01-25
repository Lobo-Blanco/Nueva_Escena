<?php
/**
 * Dailyscript - Web | App | Media
 *
 * Descripcion: Controlador que se encarga de la gestión de la configuración del sistema
 *
 * @category
 * @package     Controllers
 * @author      Iván D. Meléndez (ivan.melendez@dailycript.com.co)
 * @copyright   Copyright (c) 2013 Dailyscript Team (http://www.dailyscript.com.co)
 */

class ConfiguracionController extends AdminController {

    /**
     * Método que se ejecuta antes de cualquier acción
     */
    protected function before_filter() {
        //Se cambia el nombre del módulo actual
        $this->page_title = 'Configuración del sistema';
    }

    public function index() {
        View::setPath("admin/Configuracion");
        View::select("index", NULL);
    }

    /**
     * Método principal para las configuraciones básicas
     */
    public function config() {
        View::setPath("admin/configuracion");
        View::template(NULL);

        if(Input::hasPost('application')) {
            try {
                $this->write("config", Input::post('application'), 'application');
                Flash::valid('El archivo de configuración se ha actualizado correctamente!');
            } catch(KumbiaException $e) {
                Flash::error('Oops!. Se ha realizado algo mal internamente. <br />Intentalo de nuevo!.');
            }
            Input::delete('application');
        }
        $this::read('config', true);
        $this->page_module = 'Configuración básica';
    }

    /**
     * Método para editar el routes
     */
    public function routes() {
        if(Input::hasPost('routes')) {
            try {
                $this::write("routes", Input::post('routes'), "routes");
                Flash::valid('El archivo de enrutamiento se ha actualizado correctamente!');
            } catch(KumbiaException $e) {
                Flash::error('Oops!. Se ha realizado algo mal internamente. <br />Intentalo de nuevo!.');
            }
            Input::delete('routes');
        }
        $this->routes = Config::read('routes', true);
        $this->page_module = 'Configuración de enrutamientos';
    }

    /**
     * Método para editar el databases
     */
    public function databases() {
        View::setPath("admin/configuracion");
        View::template(NULL);

        if(Input::hasPost('development') && Input::hasPost('production')) {
            try {
                $this::write("databases", Input::post('development'), 'development');
                $this::write("databases", Input::post('production'), 'production');
                Flash::valid('El archivo de conexión se ha actualizado correctamente!');
            } catch(KumbiaException $e) {
                Flash::error('Oops!. Se ha realizado algo mal internamente. <br />Intentalo de nuevo!.');
            }
            Input::delete('databases');
        }
        $this->read('databases', true);
        $this->page_module = 'Configuración de conexión';
    }

    /**
     * Método para verificar la conexión de la bd
     */
    public function test() {
        if(!Input::isAjax()) {
            Flash::error('Acceso incorrecto para la verificación del sistema.');
            return DwRedirect::toRoute('module: dashboard', 'controller: index');
        }
        if(!Input::hasPost('development') OR !(Input::hasPost('production')) ) {
            Flash::error('Oops!. No hemos recibido algún parámetro de configuración.');
        } else {
            if(Input::hasPost('development')) {
                Sistema::testConnection(Input::post('development'), 'development', true);
            }
            If(Input::hasPost('production')) {
                Sistema::testConnection(Input::post('production'), 'production', true);
            }
        }
        View::ajax();
    }

    /**
     * Método para resetear las configuraciones del sistema
     * @return type
     */
    public function reset() {
        try {
            if(Sistema::reset()) {
                Flash::valid('El sistema se ha reseteado correctamente!');
            }
        } catch(KumbiaException $e) {
            Flash::error('Se ha producido un error al resetear la configuración del sistema.');
        }
        return DwRedirect::toAction('index');
    }

    private function read($file, $force=FALSE) {
        $vars = Config::read($file, $force);

        //echo print_r($vars, true);
        foreach($vars as $seccion => $filas) {
            foreach($filas as $variable => $valor) {
        //echo "<br/>1-".$seccion."-".$variable."-".$valor."<br/><br/>";
        //echo "2-".($vars[$seccion][$variable] == '1' ? "Si" : "No")."<br/><br/>";
                if ($valor == "1") {
                    Config::set("$file.$seccion.$variable","On");
                } else if (empty($valor)) {
                    Config::set("$file.$seccion.$variable",($file=="databases") ? NULL : "Off");
                }
        //echo "3-".$seccion."-".$variable."-".Config::get("$file.$seccion.$variable")."<br/><br/>";
            }
        }
        //echo print_r(config::get($file, true));
        return $vars;
    }

    private function write($file, $data, $source) {
        $vars = self::read($file, true);

        //
        // Hago una copia del archivo
        //
        $org = APP_PATH."config/$file.ini";//Archivo actual
        @chmod(APP_PATH . "config/$file.ini", 0777);//Le damos permisos para editar
        //Verifico si tiene copia del original, sino se crea
        if(!is_file(APP_PATH."config/$file.org.ini")) {
            //@TODO Verificar que funcione en windows
            $org = APP_PATH."config/$file.ini";
            $des = APP_PATH."config/$file.org.ini";
            copy($org, $des);//Copio el actual y lo paso a original
            @chmod("$des", 0777);//Permisos
            unlink($org);//Elimino el original para crear el nuevo
            touch($des);//Creo el nuevo .ini
        }

        //
        // Armo el archivo
        //
        $ini = ";; Archivo de configuración".PHP_EOL;
        $ini.= PHP_EOL;
        $ini.= "; Si desea conocer más acerca de este archivo".PHP_EOL;
        $ini.= "; puede abrir el archivo $file.org.ini, el cual tendrá".PHP_EOL;
        $ini.= "; la descripción de los parámetros aplicados.".PHP_EOL;
        $ini.= PHP_EOL;

        //
        // Verifico si no está lal seccion especificada para crearlo
        //
        if(!array_key_exists($source, $vars)) {
            $vars[$source] = $data;
        }

        //
        // Recorro el archivo para ver que variables cambian, se crean o se eliminan
        //
        foreach($vars as $seccion => $filas) {
            $ini.= "[$seccion]".PHP_EOL;
//echo "INI-Start="."[$seccion]".PHP_EOL."<br/>";
            if(is_array($filas)) {
                foreach($filas as $variable => $valor) {
                    if($source && $seccion==$source) {
                        if(array_key_exists($variable, $data)) {
                            if($data[$variable]!='delete-var') {//Verifico si es para eliminar la variable
                                $valor = $data[$variable];
                            } else {
                                continue;
                            }
                        }
                    }
                    if ( in_array($valor , array('On', 'Off')) || is_numeric($valor) ) {
                        $ini.= "$variable = $valor" . PHP_EOL;
                    } else {
                        $valor = Filter::get($valor, 'htmlspecialchars');
                        $ini.= "$variable = $valor" . PHP_EOL;
                    }
//echo "INI-Var1="."$variable = $valor" . PHP_EOL."<br/>";
                }

                if($source && $seccion==$source) { //Verifico si está en la seccion correspondiente
                    foreach($data as $variable => $valor) { //Verifico que variables se crean
                        if(!array_key_exists($variable, $filas)) {
                            if ( in_array($valor , array('On', 'Off')) || is_numeric($valor) ) {
                                $ini.= "$variable = $valor" . PHP_EOL;
                            } else {
                                $valor = Filter::get($valor, 'htmlspecialchars');
                                $ini.= "$variable = $valor" . PHP_EOL;
                            }
//echo "INI-Var2="."$variable = $valor" . PHP_EOL."<br/>";
                        }
                    }
                }
            }
            $ini.= PHP_EOL;
        }
        $ini.= PHP_EOL;
//echo "INI_End=".PHP_EOL."<br/>";
        $rs = file_put_contents(APP_PATH . "config/$file.ini", $ini);
        @chmod(APP_PATH . "config/$file.ini", 0777);
        //Actualizo las variables de configuracion
        self::read($file, '', TRUE);
        return $rs;
    }
}

