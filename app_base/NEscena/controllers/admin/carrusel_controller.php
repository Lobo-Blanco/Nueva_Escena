<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */

/**
* Carga del modelo carrusel...
*/

Load::models('carrusel');

class CarruselController extends AdminController {
    /**
        * Obtiene una lista para paginar los carrusel
    */
    public function index($page=1) {
        $this->listCarrusel = (new carrusel())->getCarrusel($page);
        View::setPath("admin/carrusel");
        View::select("index", NULL);
    }

    /**
    * Crea un Registro
    */
    public function agregar() {
        View::setPath("admin/carrusel");
        View::template(NULL);

        /**
        * Se verifica si el usuario envio el form (submit) y si ademas
        * dentro del array POST existe uno llamado "carrusel"
        * el cual aplica la autocarga de objeto para guardar los
        * datos enviado por POST utilizando autocarga de objeto
        */
        if (Input::hasPost('carrusel')) {
            /**
            * se le pasa al modelo por constructor los datos del form y ActiveRecord recoge esos datos
            * y los asocia al campo correspondiente siempre y cuando se utilice la convención
            * model.campo
            */
            $this->carrusel = new carrusel(Input::post('carrusel'));

            //En caso que falle la operación de guardar
            if(!$this->carrusel->create()) {
                Flash::error('carrusel NO añadido');
            }else{
                Redirect::toAction('index');
            }
        }
    }

    /**
    * Edita un Registro
    */
    public function editar($id = null) {
        View::setPath("admin/carrusel");
        View::template(NULL);

        if($id != null) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->carrusel = (new carrusel)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('carrusel')) {
                // Se hace asi para limpiar los campos check
                $this->carrusel = new carrusel(Input::post('carrusel'));

                if(!$this->carrusel->update()){
                    Flash::error('carrusel NO modificado');
                } else {
                    Redirect::toAction('index');
                }
            }
        }
    }

    /**
    * Eliminar un carrusel
    *
    * @param int $id
    */
    public function borrar($id = null) {
        if ($id) {
            $carrusel = (new carrusel)->find((int)$id);
            if (!$carrusel->delete((int)$id)) {
                Flash::error('carrusel NO borrado');
            }
        }

        //enrutando al index para listar los carrusel
        Redirect::toAction('index');
    }
}