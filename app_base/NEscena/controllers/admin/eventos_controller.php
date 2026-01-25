<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */

/**
* Carga del modelo eventos...
*/

Load::models('eventos');

class EventosController extends AdminController {
    /**
        * Obtiene una lista para paginar los eventos
    */
    public function index($page=1) {
        $this->listEventos = (new Eventos())->getPaginate($page);
        View::setPath("admin/eventos");
        View::select("index", NULL);
    }

    /**
    * Crea un Registro
    */
    public function agregar($page) {
        View::setPath("admin/eventos");
        View::template(NULL);

        $this->page = $page;

        /**
        * Se verifica si el usuario envio el form (submit) y si ademas
        * dentro del array POST existe uno llamado "evento"
        * el cual aplica la autocarga de objeto para guardar los
        * datos enviado por POST utilizando autocarga de objeto
        */
        if (Input::hasPost('evento')) {
            /**
            * se le pasa al modelo por constructor los datos del form y ActiveRecord recoge esos datos
            * y los asocia al campo correspondiente siempre y cuando se utilice la convención
            * model.campo
            */
            $this->evento = new eventos(Input::post('evento'));

            if ($this->evento->inicial == NULL) $this->evento->inicial = $this->evento->fecha;

            //En caso que falle la operación de guardar
            if(!$this->evento->create()) {
                Flash::error('Evento NO añadido');
            }else{
                Redirect::toAction('index/' . $page);
            }
        }
    }

    /**
    * Edita un Registro
    */
    public function editar($id = null,$page) {
        View::setPath("admin/eventos");
        View::template(NULL);

        $this->page = $page;

        if($id != null) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->evento = (new Eventos)->find((int)$id);
	        $this->evento->inicial=Varios::date2mysql($this->evento->inicial);
    	    $this->evento->fecha=Varios::date2mysql($this->evento->fecha);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('evento')) {
                // Se hace asi para limpiar los campos check
                $this->evento = new eventos(Input::post('evento'));
                if ($this->evento->inicial == NULL) $this->evento->inicial = $this->evento->fecha;

                if(!$this->evento->update()){
                    Flash::error('Evento NO modificado');
                } else {
                    Redirect::toAction('index/' . $page);
                }
            }
        }
    }

    public function copiar($id = null,$page) {
        View::setPath("admin/eventos");
        View::select("agregar", NULL);

        $this->page = $page;
        
        if($id != null){
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->evento = (new Eventos)->find((int)$id);
            $this->evento->inicial=Varios::date2mysql($this->evento->inicial);
            $this->evento->fecha=Varios::date2mysql($this->evento->fecha);
            $this->evento->gestionado = false;
            $this->evento->entradas = 0;

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('evento')){
                $this->evento = new Eventos(Input::post('evento'));

                if ($this->evento->inicial == NULL) $this->evento->inicial = $this->evento->fecha;

                if(!$this->evento->create()) {
                    Flash::error('Evento NO añadido');
                } else {
                    Redirect::toAction('index/' . $page);
                }
            }
        }
    }

    /**
    * Eliminar un evento
    *
    * @param int $id
    */
    public function borrar($id = null, $page) {
        View::setPath("admin/eventos");
        View::template(NULL);

        $this->page = $page;

        if ($id) {
            $evento = (new Eventos)->find((int)$id);
            $archivo = $evento->archivo;
            if (!$evento->delete((int)$id)) {
                Flash::error('Evento NO borrado');
            }
        }

        Redirect::toAction('index/' . $page);
    }

    public function foto($id = null, $page) {
        View::setPath("admin/eventos");
        View::template(NULL);

        $this->page = $page;

        if ($id) {
            $this->evento = (new Eventos)->find((int)$id);
            if (Input::hasPost('clear')) {  //para saber si se envió el form
                if (Input::post('clear') == 'SI') {
                    if (@unlink(FILE_PATH . 'img/eventos/' . $this->evento->archivo)) {
                        $this->evento->archivo = NULL;
                        $this->evento->update();
                        Flash::valid('Foto del evento eliminada...!!!');
                        Redirect::toAction('index');
                    } else {
                        Flash::warning('Foto del evento NO eliminada...!!!');
                    }
                } else {
                    //llamamos a la libreria y le pasamos el nombre del campo file del formulario
                    //el segundo parametro de Upload::factory indica que estamos subiendo una imagen
                    //por defecto la libreria Upload trabaja con fotos...
                    $foto = Upload::factory('archivo', 'image');
                    $foto->setExtensions(array('jpg', 'png', 'gif'));//le asignamos las extensiones a permitir
                    $foto->setPath(FILE_PATH . "img/eventos");
                    $nombre = date('is') . $_FILES['archivo']['name'];
                    if ($foto->save(pathinfo($nombre,PATHINFO_FILENAME))) {
                        $this->evento->archivo = $nombre;
                        $this->evento->update();
                        Flash::valid("Imágen guardada con el nombre: $nombre");
                        Redirect::toAction('index');
                    } else {
                        Flash::warning('No se ha podido guardar la imagen...!!!');
                    }
                }
            }

            Redirect::toAction('index/' . $page);
        }
    }
}