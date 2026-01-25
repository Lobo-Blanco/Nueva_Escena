<?php

Load::models('talleres');

class talleresController extends AdminController {
    /**
        * Obtiene una lista para paginar las talleres
    */
    public function index($idCurso, $idSeccion, $page=1) {
        $this->listTalleres = (new talleres())->getPaginate($idCurso, $idSeccion, $page);
        $this->idCurso = $idCurso;
        $this->idSeccion = $idSeccion;
        $this->anno = (new cursos())->find($idCurso)->anno;
        $this->seccion = (new secciones())->find($idSeccion)->nombre;

        View::setPath("admin/talleres");
        View::select("index", NULL);
    }

    /**
    * Crea un Registro
    */
	public function agregar($idCurso, $idSeccion) {
        View::setPath("admin/talleres");
        View::template(NULL);

        $this->idCurso = $idCurso;
        $this->idSeccion = $idSeccion;
        $this->anno = (new cursos())->find($idCurso)->anno;
        $this->seccion = (new secciones())->find($idSeccion)->nombre;

        /**
        * Se verifica si el usuario envio el form (submit) y si ademas
        * dentro del array POST existe uno llamado "talleres"
        * el cual aplica la autocarga de objeto para guardar los
        * datos enviado por POST utilizando autocarga de objeto
        */
        if (Input::hasPost('talleres')) {
            /**
            * se le pasa al modelo por constructor los datos del form y ActiveRecord recoge esos datos
            * y los asocia al campo correspondiente siempre y cuando se utilice la convención
            * model.campo
            */
            $this->talleres = new talleres(Input::post('talleres'));
            $this->talleres->cursos_id = $idCurso;
            $this->talleres->secciones_id = $idSeccion;

            //En caso que falle la operación de guardar
            if(!$this->talleres->create()) {
                Flash::error('Taller NO añadido');
            }else{
                Redirect::toAction('index/'.$idCurso."/".$idSeccion);
            }
        }
	}

	public function editar($id = null) {
        View::setPath("admin/talleres");
        View::template(NULL);

        if($id != null) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->talleres = (new talleres)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('talleres')) {
                // Se hace asi para limpiar los campos check
                $this->talleres = new talleres(Input::post('talleres'));

                if(!$this->talleres->update()){
                    Flash::error('Taller NO modificado');
                } else {
                    Redirect::toAction('index/'.$this->talleres->cursos_id."/".$this->talleres->secciones_id);

                }
            }
        }
	}

	public function borrar($id = 0) {
        if ($id) {
            $talleres = (new talleres)->find((int)$id);

            if (!$talleres->delete((int)$id)) {
                Flash::error('Taller NO borrado');
            }
        }

        Redirect::toAction('index/'.$talleres->cursos_id."/".$talleres->secciones_id);
    }

	public function copiar($id = 0) {
        View::setPath("admin/talleres");
        View::template(NULL);

        if ($id > 0) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->talleres = (new talleres)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('talleres')) {
                // Creo un taller nuevo a partir de los datos
                $this->talleres->nombre = Input::post('talleres.nombre');
                $this->talleres->activo = 0;
                $this->talleres->completo = 0;
                $this->talleres->en_preparacion = 0;
                $this->talleres->id = 0;
        
                if (!$this->talleres->create()) {
                    Flash::error('Taller NO copiado');
                }

                Redirect::toAction('index/'.$this->talleres->cursos_id."/".$this->talleres->secciones_id);
            }
        }
    }

	public function transferir($id = 0) {
        View::setPath("admin/talleres");
        View::template(NULL);

        if ($id > 0) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->talleres = (new talleres)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('talleres')) {
                // Creo un taller nuevo a partir de los datos
                $this->talleres->secciones_id = Input::post('talleres.seccion');

                if (!$this->talleres->update()) {
                    Flash::error('Taller NO transferido');
                }

                Redirect::toAction('index/'.$this->talleres->cursos_id."/".$this->talleres->secciones_id);
            }
        }
    }

    public function alumnos($id  = 0) {
        View::setPath("admin/talleres");
        View::template(NULL);

        if ($id > 0) {
            $this->taller = (new talleres)->find((int)$id);
            $this->alumnos = Load::Model("tallerAlumno")->find("conditions: talleres_id=$id");
        }
    }

    public function borrarAlumno($idAlumno, $idTaller) {
        // Borro el taller en que está inscrito el alumno
        // Envío un correo a Juanjo indicando que ese alumno ya no está en ese taller.
    }
}
?>