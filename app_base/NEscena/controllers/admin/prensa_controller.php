<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */

/**
* Carga del modelo prensa...
*/

Load::models('prensa');

class PrensaController extends AdminController {
    /**
        * Obtiene una lista para paginar los recortes de prensa
    */
    public function index($page=1) {
        $this->listPrensa = (new Prensa())->getPaginate($page);
        View::setPath("admin/prensa");
        View::select("index", NULL);
    }

    /**
    * Crea un Registro
    */
    public function agregar() {
        View::setPath("admin/prensa");
        View::template(NULL);

        /**
        * Se verifica si el usuario envio el form (submit) y si ademas
        * dentro del array POST existe uno llamado "prensa"
        * el cual aplica la autocarga de objeto para guardar los
        * datos enviado por POST utilizando autocarga de objeto
        */
        if (Input::hasPost('prensa')) {
            /**
            * se le pasa al modelo por constructor los datos del form y ActiveRecord recoge esos datos
            * y los asocia al campo correspondiente siempre y cuando se utilice la convención
            * model.campo
            */
            $this->prensa = new Prensa(Input::post('prensa'));

            //En caso que falle la operación de guardar
            if(!$this->prensa->create()) {
                Flash::error('Recorte de Prensa NO añadido');
            } else {
                Redirect::toAction('index');
            }
        }
    }

    /**
    * Edita un Registro
    */
    public function editar($id = null) {
        View::setPath("admin/prensa");
        View::template(NULL);

        if($id != null) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->prensa = (new Prensa)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('prensa')) {
                // Se hace asi para limpiar los campos check
                $this->prensa = new prensa(Input::post('prensa'));

                if(!$this->prensa->update()){
                    Flash::error('Recorte de Prensa NO modificado');
                } else {
                    Redirect::toAction('index');
                }
            }
        }
    }

    /**
    * Eliminar un recorde de prensa
    *
    * @param int $id
    */
    public function borrar($id = null) {
        if ($id) {
            $prensa = (new Prensa)->find((int)$id);
            $archivo = $prensa->enlaceinterno;
            if (!$prensa->delete((int)$id)) {
                Flash::error('Recorte de Prensa NO borrado');
            }
        }

        //enrutando al index para listar los recortes de prensa
        Redirect::toAction('index');
    }

    public function foto($id = null) {
        View::setPath("admin/prensa");
        View::template(NULL);

        if ($id) {
            $this->prensa = (new Prensa)->find((int)$id);
            if (Input::hasPost('clear')) {  //para saber si se envió el form
                if (Input::post('clear') == 'SI') {
                    if (@unlink(FILE_PATH . 'img/prensa/' . $this->prensa->enlaceinterno)) {
                        $this->prensa->enlaceinterno = NULL;
                        $this->prensa->update();
                        Flash::valid('Foto de Prensa eliminada...!!!');
                        Redirect::toAction('index');
                    } else {
                        Flash::warning('Foto de Prensa NO eliminada...!!!');
                    }
                } else {
                    //llamamos a la libreria y le pasamos el nombre del campo file del formulario
                    //el segundo parametro de Upload::factory indica que estamos subiendo una imagen
                    //por defecto la libreria Upload trabaja con archivos...
                    $archivo = Upload::factory('archivo', 'image');
                    $archivo->setExtensions(array('jpg', 'png', 'gif'));//le asignamos las extensiones a permitir
                    $archivo->setPath(FILE_PATH . "img/prensa");
                    $nombre = date('is') . $_FILES['archivo']['name'];
                    if ($archivo->save(pathinfo($nombre,PATHINFO_FILENAME))) {
                        $this->prensa->enlaceinterno = $nombre;
                        $this->prensa->update();
                        Flash::valid('Imágen guardada con el nombre: $nombre');
                        Redirect::toAction('index');
                    } else {
                        //Flash::warning('No se ha Podido Subir la imagen...!!!');
                    }
                }
            }
        }
    }
}