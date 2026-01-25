<?php
class Cursos extends ActiveRecord {
	public function getAnno() {
		return date("Y") - (date("m") > 5 ? 0 : 1);
	}

	public function getPaginate($page, $ppage=20) {
		return $this->paginate("page: $page", "per_page: $ppage", "order: fechaInicio desc");
	}

	public function after_delete() {
		@unlink(FILE_PATH . 'img/escuela/' . $this->banner);
		Flash::valid("Curso $this->anno borrado.");
     }

	public function after_create() {
		Flash::valid("Curso $this->anno añadido.");
     }

	public function after_update() {
		Flash::valid("Curso $this->anno actualizado.");
     }

	public function before_save() {
		if (!preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$this->fechaInicio)) {
	        $this->fechaInicio=Varios::date2mysql($this->fechaInicio);
    	    $this->fechaFin=Varios::date2mysql($this->fechaFin);
		}
		$this->activo = $this->activo ? 1 : 0;
	}

	public function buscar($anno) {
    	return $this->find_first("conditions: activo and anno = '" . $anno . "'");
	}

	public function cursoActual() {
		$ahora=date("Y-m-d");
		$actual = $this->find_first("conditions: fechaInicio<='".$ahora."' and fechaFin>='".$ahora."'");
		if ($actual === false) {
			$ahora=date("Y");
			$actual = $this->find_first("conditions: YEAR(fechaFin)='".$ahora."'");
		}
		return $actual;
	}
}