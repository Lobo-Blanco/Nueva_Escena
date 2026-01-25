<?php
/**
 */
class NormasController extends AdminController
{
    protected function after_filter()
    {
        View::setPath("admin/normas");
    }

	public function index() {
        View::template(null);
	}

    public function normas() {
    	$this::ficheros("Normas de funcionamiento", "normas");
    }

    public function privado() {
        $this::ficheros("Política de Provacidad", "privado");
    }

    private function ficheros($titulo, $guardar) {
    	$this->titulo = $titulo;
    	$this->guardar = $guardar;
    	$path = FILE_PATH . "files/"  . $guardar . ".txt";
    	if (Input::hasPost('value')) {
    		$valor = $this::guardar_fichero_completo($path, utf8_decode(Input::post('value')));
    		if ($valor === false) {
                Flash::error($this->titulo . ' NO guardado');
            } else {
                Flash::valid($this->titulo . ' guardado');
    		}
            View::select("index",NULL);
    	} else {
            $valor = utf8_encode($this::leer_fichero_completo($path));
	    	if ($valor === false) {
	    		Flash::error("No puedo leer " - $this->titulo);
				View::select(NULL, NULL);
	    	} else {
		    	$this->value = $valor;
		        View::select("edicion",null);
	    	}
        }
    }

    public function install()
    {
		exit(Redirect::to("administration/modules"));
	}
	
    public function uninstall()
    {
		$files = array
		(
			'controllers/administration/normas_controller.php',
            'views/admin/normas/index.phtml',
            'views/admin/normas/edicion.phtml'
		);
		
		foreach ($files as $file)
		{
			$filename  = APP_PATH . $file;
			@unlink($filename);
		}
		
		@rmdir(APP_PATH . 'views/admin/normas');

		exit(Redirect::to("administration/modules"));
    }

    public function leer_fichero_completo($nombre_fichero){
        //abrimos el archivo de texto y obtenemos el identificador
        if ( !file_exists($nombre_fichero) ) {
            return "";
        }

        $fichero_texto = fopen ($nombre_fichero, "r");
        //obtenemos de una sola vez todo el contenido del fichero
        //OJO! Debido a filesize(), sólo funcionará con archivos de texto
        $contenido_fichero = fread($fichero_texto, filesize($nombre_fichero));
        return $contenido_fichero;
    }

    public function guardar_fichero_completo($nombre_fichero, $contenido_fichero){
        //abrimos el archivo de texto y obtenemos el identificador
        $fichero_texto = fopen ($nombre_fichero, "w+");
        //guardamos de una sola vez todo el contenido del fichero
        $num_written = fwrite($fichero_texto, $contenido_fichero);
        return $num_written;
    }
}
