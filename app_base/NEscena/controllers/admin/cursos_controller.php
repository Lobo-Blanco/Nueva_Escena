<?php

Load::models('cursos');

class CursosController extends AdminController {
    /**
        * Obtiene una lista para paginar los cursos
    */
    public function index($page=1) {
        $this->listCursos = (new Cursos())->getPaginate($page);
        View::setPath("admin/cursos");
        View::select("index", NULL);
    }

    /**
    * Crea un Registro
    */
	public function agregar() {
        View::setPath("admin/cursos");
        View::template(NULL);

        /**
        * Se verifica si el usuario envio el form (submit) y si ademas
        * dentro del array POST existe uno llamado "cursos"
        * el cual aplica la autocarga de objeto para guardar los
        * datos enviado por POST utilizando autocarga de objeto
        */
        if (Input::hasPost('cursos')) {
            /**
            * se le pasa al modelo por constructor los datos del form y ActiveRecord recoge esos datos
            * y los asocia al campo correspondiente siempre y cuando se utilice la convención
            * model.campo
            */
            $this->cursos = new cursos(Input::post('cursos'));

            //En caso que falle la operación de guardar
            if(!$this->cursos->create()) {
                Flash::error('Curso NO añadido');
            }else{
                Redirect::toAction('index');
            }
        }
	}

	public function editar($id = null) {
        View::setPath("admin/cursos");
        View::template(NULL);

        if($id != null) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->cursos = (new cursos)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('cursos')) {
                // Se hace asi para limpiar los campos check
                $this->cursos = new cursos(Input::post('cursos'));

                if(!$this->cursos->update()){
                    Flash::error('Curso NO modificado');
                } else {
                    Redirect::toAction('index');
                }
            }
        }
	}

    public function borrar($id = 0) {
        if ($id) {
            $cursos = (new cursos)->find((int)$id);
            $banner = $cursos->banner;

            if (!$cursos->delete((int)$id)) {
                Flash::error('Curso NO borrado');
            } else {
                $cursos->sql("DELETE from Secciones Where cursos_id = " . $id);
                $cursos->sql("DELETE from Talleres Where cursos_id = " . $id);
            }
        }

        Redirect::toAction('index');
    }

	public function copiar($id = null) {
        View::setPath("admin/cursos");
        View::select("copiar", NULL);

        /**
        * Se verifica si el usuario envio el form (submit) y si ademas
        * dentro del array POST existe uno llamado "cursos"
        * el cual aplica la autocarga de objeto para guardar los
        * datos enviado por POST utilizando autocarga de objeto
        */
        if ($id != null) {
            //Aplicando la autocarga de objeto, para comenzar la edición
            $this->cursos = (new cursos)->find((int)$id);

            //se verifica si se ha enviado el formulario (submit)
            if(Input::hasPost('cursos')) {
                // Creo un curso nuevo a partir de los datos
                $this->cursos = new cursos(Input::post('cursos'));

                if(!$this->cursos->create()){
                    Flash::error('cursos NO añadido');
                } else {
                	/*
                	Aqui copio la información del curso
					*/

                    // Tomo el id del curso recién creado
                	$newIdCurso = $this->cursos->id;

					// Listo las secciones del curso antiguo
					$secciones = (new Secciones())->listarIdCurso($id);

					// Y para cada sección
					foreach ($secciones as $seccion) {
                        // Apunto el id de la sección para leer los talleres
						$idSeccion = $seccion->id;

                        // Creo una nueva sección del nuevo curso
                        $seccion->id = 0;
						$seccion->cursos_id = $newIdCurso;
						$seccion->create();

                        // Tomo el id de la sección recién creada
						$newIdSeccion = $seccion->id;

						// Listo los talleres del curso antiguo
						$talleres = (new Talleres())->listarIdCursoSeccion($id, $idSeccion);

						// Y para cada taller
						foreach ($talleres as $taller) {
                            // Creo un nuevo taller para esa sección
                            $taller->id = 0;
							$taller->cursos_id = $newIdCurso;
							$taller->secciones_id = $newIdSeccion;
							$taller->create();
						}
					}
                    Flash::valid('Curso copiado');

                    Redirect::toAction('index');
                }
            }
        }
    }

	public function banner($id = null) {
        View::setPath("admin/cursos");
        View::template(NULL);

        if ($id) {
            $this->cursos = (new cursos)->find((int)$id);

            if (Input::hasPost('borrar')) {  //para saber si se envió el form
                if (Input::post('borrar') == 'SI') {
                    if (@unlink(FILE_PATH . 'img/escuela/' . $this->cursos->banner)) {
                        $this->cursos->banner = NULL;
                        $this->cursos->update();
                        Flash::valid('Foto del cursos eliminada...!!!');
                        Redirect::toAction('index');
                    } else {
                        Flash::warning('Foto del curso NO eliminada...!!!');
                    }
                } else {
                    //llamamos a la libreria y le pasamos el nombre del campo file del formulario
                    //el segundo parametro de Upload::factory indica que estamos subiendo una imagen
                    //por defecto la libreria Upload trabaja con fotos...
                    $foto = Upload::factory('banner', 'image');
                    $foto->setExtensions(array('jpg', 'png', 'gif'));//le asignamos las extensiones a permitir
                    $foto->setPath(FILE_PATH . "img/escuela");
                    $nombre = date('is') . $_FILES['banner']['name'];
                    if ($foto->save(pathinfo($nombre,PATHINFO_FILENAME))) {
                        $this->cursos->banner = $nombre;
                        $this->cursos->update();
                        Flash::valid("Imágen guardada con el nombre: $nombre");
                        Redirect::toAction('index');
                    } else {
                        //Flash::warning('No se ha podido guardar la imagen...!!!');
                    }
                }
            }

        }

        //Redirect::toAction('index');
	}
}
?>