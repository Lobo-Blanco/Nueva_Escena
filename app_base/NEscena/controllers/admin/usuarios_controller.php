<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */

/**
* Carga del modelo usuarios...
*/

Load::models('usuarios');

class UsuariosController extends AdminController {
    /**
        * Obtiene una lista para paginar los usuarios
    */
    public function index($page=1) {
        $this->listUsuarios = (new usuarios())->getUsuarios($page);
        View::setPath("admin/usuarios");
        View::select("index", NULL);
    }

    /**
    * Crea un Registro
    */
    public function agregar() {
        View::setPath("admin/usuarios");
        View::template(NULL);
        /**
        * Se verifica si el usuario envio el form (submit) y si ademas
        * dentro del array POST existe uno llamado "usuarios"
        * el cual aplica la autocarga de objeto para guardar los
        * datos enviado por POST utilizando autocarga de objeto
        */
        if (Input::hasPost('usuarios')) {
            /**
            * se le pasa al modelo por constructor los datos del form y ActiveRecord recoge esos datos
            * y los asocia al campo correspondiente siempre y cuando se utilice la convención
            * model.campo
            */
            $this->usuarios = new usuarios(Input::post('usuarios'));

            //En caso que falle la operación de guardar
            if(!$this->usuarios->create()) {
                Flash::error('Usuario NO añadido');
            }else{
                Redirect::toAction('index');
            }
        }
    }

    /**
    * Edita un Registro
    */
    public function editar($id = null) {
        View::setPath("admin/usuarios");
        View::template(NULL);

        if($id != null) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->usuarios = (new usuarios)->find((int)$id);
            $password = $this->usuarios->password;

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('usuarios')) {
                // Se hace asi para limpiar los campos check
                $this->usuarios = new usuarios(Input::post('usuarios'));
                $this->usuarios->password = $password;

                if(!$this->usuarios->update()){
                    Flash::error('Usuario NO modificado');
                } else {
                    Redirect::toAction('index');
                }
            }
        }
    }

    /**
    * Eliminar un usuario
    *
    * @param int $id
    */
    public function borrar($id = null) {
        if ($id) {
            $usuario = (new usuarios)->find((int)$id);
            if (!$usuario->delete((int)$id)) {
                Flash::error('Usuario NO borrado');
            }
        }

        Redirect::toAction('index');
    }

    function password($id = null) {
        View::setPath("admin/usuarios");
        View::template(NULL);

        if($id != null) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->usuarios = (new usuarios)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('usuarios')) {
                $this->usuarios->password = Input::post('usuarios')['password'];

                if(!$this->usuarios->update()){
                    Flash::error('Usuario NO modificado');
                } else {
                    Redirect::toAction('index');
                }
            }
        }
    }
}