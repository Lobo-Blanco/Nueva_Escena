<?php

Load::models('secciones');

class SeccionesController extends AdminController {
    /**
        * Obtiene una lista para paginar las secciones
    */
    public function index($idCurso, $page=1) {
        $this->listSecciones = (new secciones())->getPaginate($idCurso, $page);
        $this->idCurso = $idCurso;
        $this->anno = (new cursos())->find($idCurso)->anno;
        View::setPath("admin/secciones");
        View::select('index', NULL);
    }

    /**
    * Crea un Registro
    */
	public function agregar($idCurso) {
        View::setPath("admin/secciones");
        View::template(NULL);

        $this->idCurso = $idCurso;
        $this->anno = (new cursos())->find($idCurso)->anno;

        /**
        * Se verifica si el usuario envio el form (submit) y si ademas
        * dentro del array POST existe uno llamado "secciones"
        * el cual aplica la autocarga de objeto para guardar los
        * datos enviado por POST utilizando autocarga de objeto
        */
        if (Input::hasPost('secciones')) {
            /**
            * se le pasa al modelo por constructor los datos del form y ActiveRecord recoge esos datos
            * y los asocia al campo correspondiente siempre y cuando se utilice la convención
            * model.campo
            */
            $this->secciones = new secciones(Input::post('secciones'));
            $this->secciones->cursos_id = $idCurso;

            //En caso que falle la operación de guardar
            if(!$this->secciones->create()) {
                Flash::error('Seccion NO añadida');
            }else{
                Redirect::toAction('index/'.$idCurso);
            }
        }
	}

	public function editar($id = null) {
        View::setPath("admin/secciones");
        View::template(NULL);

        if($id != null) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->secciones = (new secciones)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('secciones')) {
                // Se hace asi para limpiar los campos check
                $this->secciones = new secciones(Input::post('secciones'));

                if(!$this->secciones->update()){
                    Flash::error('Seccion NO modificada');
                } else {
                    Redirect::toAction('index/'.$this->secciones->cursos_id);
                }
            }
        }
	}

	public function borrar($id = 0) {
        if ($id) {
            $secciones = (new secciones)->find((int)$id);

            if (!$secciones->delete((int)$id)) {
                Flash::error('Seccion NO borrada');
            } else {
            	$secciones->sql("DELETE from talleres Where secciones_id = " . $id);
            }
        }

        Redirect::toAction('index/'.$secciones->cursos_id);
    }
}
?>