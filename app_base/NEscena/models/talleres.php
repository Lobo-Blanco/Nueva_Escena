<?php
class Talleres extends ActiveRecord {
    public function initialize() {
        $this->belongs_to('secciones');
    }

    public function getPaginate($idCurso, $idSeccion, $page, $ppage=20) {
        return $this->paginate("conditions: cursos_id = " . $idCurso . " and secciones_id = " . $idSeccion, "page: $page", "per_page: $ppage", "order: activo,orden");
    }

    public function listarIdCursoSeccion($idCurso, $idSeccion) {
    	return $this->find("conditions: cursos_id = " . $idCurso . " and secciones_id = " . $idSeccion);
    }

	public function after_delete() {
		Flash::valid("Taller $this->nombre borrado.");
     }

	public function after_create() {
		Flash::valid("Taller $this->nombre añadido.");
     }

	public function after_update() {
		Flash::valid("Taller $this->nombre actualizado.");
     }

	public function before_save() {
		if (!preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$this->fechaInicio)) {
	        $this->fechaInicio=Varios::date2mysql($this->fechaInicio);
    	    $this->fechaFin=Varios::date2mysql($this->fechaFin);
			//$this->pago = $this->pago ? 1 : 0;
			$this->activo = $this->activo ? 1 : 0;
			$this->completo = $this->completo ? 1 : 0;
			$this->en_preparacion = $this->en_preparacion ? 1 : 0;
		}
	}

	public function aFecha($anno, $mes) {
		Load::Models("cursos");

		$curso = (new Cursos)->buscar((($mes <=6) ? $anno-1 : $anno));

		if ($curso == null) {
			return null;
		} else {
			return $this->find("order: fechaInicio asc", "conditions: cursos_id=" . $curso->id . " and activo and year(fechaInicio) > 0");
		}
	}
}