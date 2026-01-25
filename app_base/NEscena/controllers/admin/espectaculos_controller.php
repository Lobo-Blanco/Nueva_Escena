<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */

/**
* Carga del modelo espectaculos...
*/

Load::models('espectaculo');
Load::models('galerias');

class EspectaculosController extends AdminController {
    /**
        * Obtiene una lista para paginar los espectaculos
    */
    public function index($page=1) {
        $this->listEspectaculos = (new espectaculo())->getPaginate($page);
        View::setPath("admin/espectaculos");
        View::select("index", NULL);
    }

    /**
    * Crea un Registro
    */
    public function agregar($page) {
        View::setPath("admin/espectaculos");
        View::template(NULL);

        $this->page = $page;

        //Flash::valid(print_r($_POST,true));
        //Flash::valid(print_r($_FILES,true));
        /**
        * Se verifica si el espectaculo envio el form (submit) y si ademas
        * dentro del array POST existe uno llamado "espectaculos"
        * el cual aplica la autocarga de objeto para guardar los
        * datos enviado por POST utilizando autocarga de objeto
        */
        if (Input::hasPost('espectaculo')) {
            /**
            * se le pasa al modelo por constructor los datos del form y ActiveRecord recoge esos datos
            * y los asocia al campo correspondiente siempre y cuando se utilice la convención
            * model.campo
            */
            $this->espectaculo = new espectaculo(Input::post('espectaculo'));

            if ($_FILES['ficheroImagen']['error'] == 0) {
                $this->espectaculo->setImagen();
            }
            if ($_FILES['ficheroFlyer']['error'] == 0) {
                $this->espectaculo->setFlyer();
            }

            //En caso que falle la operación de guardar
            if(!$this->espectaculo->create()) {
                Flash::error('Espectáculo NO añadido');
            }

            Redirect::toAction('index/' . $page);
        }
    }

    /**
    * Edita un Registro
    */
    public function editar($id = null, $page) {
        View::setPath("admin/espectaculos");
        View::template(NULL);

        $this->page = $page;

        if($id != null) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->espectaculo = (new espectaculo)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('espectaculo')) {
                // Se hace asi para limpiar los campos check
                $this->espectaculo = new espectaculo(Input::post('espectaculo'));
                if(!$this->espectaculo->update()){
                    Flash::error('Espectáculo NO modificado');
                } else {
                    Redirect::toAction('index/' . $page);
                }
            }
        }
    }

    /**
    * Eliminar un espectaculo
    *
    * @param int $id
    */
    public function borrar($id = null, $page) {
        View::setPath("admin/espectaculos");
        View::template(NULL);

        $this->page = $page;

        if ($id) {
            $espectaculo = (new espectaculo)->find((int)$id);
            if (!$espectaculo->delete((int)$id)) {
                Flash::error('Espectáculo NO borrado');
            }
        }

        Redirect::toAction('index/' . $page);
    }

    public function ficheros($id = null, $page) {
        View::setPath("admin/espectaculos");
        View::template(null);

        $this->page = $page;

        if ($id) {
            $this->espectaculo = (new espectaculo)->find((int)$id);
            //para saber si se envió el form
            if (Input::hasPost('clave')) {
                $this->clave = Input::post('clave');

                if (Input::post('clave') == 'imagedel') {
                    $this->espectaculo->setImagen(false);
                    //$this->espectaculo->update();
                } elseif (Input::post('clave') == 'imageadd') {
                    $this->espectaculo->setImagen();
                    //$this->espectaculo->update();
                } elseif (Input::post('clave') == 'flyerdel') {
                    $this->espectaculo->setFlyer(false);
                    //$this->espectaculo->update();
                } elseif (Input::post('clave') == 'flyeradd') {
                    $this->espectaculo->setFlyer();
                    //$this->espectaculo->update();
                }
                
                Redirect::toAction('index/' . $page);
            }
        }
    }
}