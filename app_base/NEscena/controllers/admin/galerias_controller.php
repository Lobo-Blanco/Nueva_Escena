<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */

/**
* Carga del modelo galerias...
*/

Load::models('galerias');

class GaleriasController extends AdminController {
    /**
        * Obtiene una lista para paginar los galerias
    */
    public function index($page=1) {
        $this->listGalerias = (new galerias())->getGalerias($page);
        View::setPath("admin/galerias");
        View::select("index", NULL);
    }

    /**
    * Crea un Registro
    */
    public function agregar() {
        View::setPath("admin/galerias");
        View::template(NULL);

        /**
        * Se verifica si el usuario envio el form (submit) y si ademas
        * dentro del array POST existe uno llamado "galerias"
        * el cual aplica la autocarga de objeto para guardar los
        * datos enviado por POST utilizando autocarga de objeto
        */
        if (Input::hasPost('galerias')) {
            /**
            * se le pasa al modelo por constructor los datos del form y ActiveRecord recoge esos datos
            * y los asocia al campo correspondiente siempre y cuando se utilice la convención
            * model.campo
            */
            $this->galerias = new galerias(Input::post('galerias'));

            //En caso que falle la operación de guardar
            if(!$this->galerias->create()) {
                Flash::error('Galeria NO añadida');
            }else{
                Redirect::toAction('index');
            }
        }
    }

    /**
    * Edita un Registro
    */
    public function editar($id = null) {
        View::setPath("admin/galerias");
        View::template(NULL);

        if($id != null) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->galerias = (new galerias)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('galerias')) {
                // Se hace asi para limpiar los campos check
                $this->galerias = new galerias(Input::post('galerias'));

                if(!$this->galerias->update()){
                    Flash::error('Galeria NO modificada');
                } else {
                    Redirect::toAction('index');
                }
            }
        }
    }

    /**
    * Eliminar un galerias
    *
    * @param int $id
    */
    public function borrar($id = null) {
        if ($id) {
            $galerias = (new galerias)->find((int)$id);
            if (!$galerias->delete((int)$id)) {
                Flash::error('Galeria NO borrada');
            }
        }

        //enrutando al index para listar los galerias
        Redirect::toAction('index');
    }
}
?>