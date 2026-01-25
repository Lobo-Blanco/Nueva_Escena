<?php
class alumnosController extends AdminController {
    /**
        * Obtiene una lista para paginar los alumno
    */
    public function index($page=1) {
        $this->listAlumnos = (new alumnos)->getAlumnos($page);
        View::setPath("admin/alumnos");
        View::select("index", NULL);
    }

    /**
    * Crea un Registro
    */
    public function agregar($page) {
        View::setPath("admin/alumnos");
        View::template(NULL);

        $this->page = $page;

        /**
        * Se verifica si el usuario envio el form (submit) y si ademas
        * dentro del array POST existe uno llamado "alumno"
        * el cual aplica la autocarga de objeto para guardar los
        * datos enviado por POST utilizando autocarga de objeto
        */
        if (Input::hasPost('alumno')) {
            /**
            * se le pasa al modelo por constructor los datos del form y ActiveRecord recoge esos datos
            * y los asocia al campo correspondiente siempre y cuando se utilice la convención
            * model.campo
            */
            $this->alumno = new alumnos(Input::post('alumno'));
            $this->alumno->Anno = date("Y") - (date("m") > 6 ? 0 : 1);

            //En caso que falle la operación de guardar
            //En caso que falle la operación de guardar
            if(!$this->alumno->create()) {
                Flash::error('Alumno NO añadido');
            }else{
                Redirect::toAction('index/' . $page);
            }
        }
    }

    /**
    * Edita un Registro
    */
    public function editar($id = null, $page) {
        View::setPath("admin/alumnos");
        View::template(NULL);

        $this->page = $page;

        if($id) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->alumno = (new alumnos)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('alumno')) {
                // Se hace asi para limpiar los campos check
                $this->alumno = new alumnos(Input::post('alumno'));

                if(!$this->alumno->update()){
                    Flash::error('Alumno NO modificado');
                } else {
                    Redirect::toAction('index/' . $page);
                }
            }
        }
    }

    /**
    * EMostrar los talleres en que se ha matriculado el alumno
    *
    * @param int $id
    */
    public function talleres($id = null, $page) {
        View::setPath("admin/alumnos");
        View::template(NULL);

        if($id != null) {
            $this->alumno = (new Alumnos)->find((int)$id);
            $this->tallerAlumno = Load::Model("tallerAlumno")->find("conditions: alumnos_id=$id");
        }

        //enrutando al index para listar los recortes de alumno
        //View::select(NULL, NULL);
    }

    /**
    * Eliminar un registro de alumno
    *
    * @param int $id
    */
    public function borrar($id = null, $page) {
        View::setPath("admin/alumnos");
        View::template(NULL);

        $this->page = $page;

        if ($id) {
            $alumno = (new alumnos)->find((int)$id);

            if (!$alumno->delete((int)$id)) {
                Flash::error('Alumno NO borrado');
            }
        }

        //enrutando al index para listar los registro de alumno
        Redirect::toAction('index/' . $page);
    }

    public function borrarTaller($idAlumno = null, $idCurso, $idSeccion, $idTaller) {
        View::setPath("admin/alumnos");
        View::template(NULL);
        if ($idAlumno) {
            $tallerAlumno = (new tallerAlumno);

            if (!$tallerAlumno->delete("conditions: alumnos_id=$idAlumno,cursos_id=$dCurso,secciones_id=$idSeccion, talleres_id=$idTaller")) {
                Flash::error('Taller NO borrado');
            } else {
                Flash::valid('Taller borrado');
            }
        }

        //enrutando al index para listar los recortes de alumno
        View::select(NULL, NULL);
    }
}
?>