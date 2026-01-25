<?php
class Secciones extends ActiveRecord {
    public function initialize() {
        $this->belongs_to('cursos');
    }

    public function getPaginate($idCurso, $page, $ppage=20) {
        return $this->paginate("conditions: cursos_id = " . $idCurso, "page: $page", "per_page: $ppage", "order: activo,orden");
    }

    public function listarIdCurso($idCurso) {
    	return $this->find("order: id", "conditions: cursos_id = " . $idCurso);
    }

    public function listarIdCursoTalleres($idCurso) {
    	return $this->find("conditions: talleres and cursos_id = " . $idCurso);
    }

	public function before_save() {
		$this->talleres = ($this->talleres ? 1 : 0);
        $this->activo = $this->activo ? 1 : 0;
	}

	public function after_delete() {
		Flash::valid("Sección $this->nombre borrada.");
    }

	public function after_create() {
		Flash::valid("Sección $this->nombre añadida.");
    }

	public function after_update() {
		Flash::valid("Sección $this->nombre actualizada.");
    }
}