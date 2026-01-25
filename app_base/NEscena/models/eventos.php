<?php
class Eventos extends ActiveRecord {
	public function getPaginate($page, $ppage=20) {
		return $this->paginate("page: $page", "per_page: $ppage", "order: inicial desc");
	}

	public function after_delete() {
		@unlink(FILE_PATH . 'img/eventos/' . $this->archivo);
		Flash::valid("Evento $this->textocorto borrado.");
     }

	public function after_create() {
		Flash::valid("Evento $this->textocorto añadido.");
     }

	public function after_update() {
		Flash::valid("Evento $this->textocorto actualizado.");
     }

	public function before_save() {
		if (!preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$this->inicial)) {
	        $this->inicial=Varios::date2mysql($this->inicial);
    	    $this->fecha=Varios::date2mysql($this->fecha);
			$this->gestionado = $this->gestionado ? 1 : 0;
			$this->activo = $this->activo ? 1 : 0;
		}
	}

	public function pendientes() {
		return $this->find("order: inicial asc", "conditions: inicial >= '" . date('Y-m-d') . "'");
	}

	public function aFecha($anno, $mes) {
		return $this->find("order: inicial asc", "conditions: activo and year(inicial) = '" . $anno . "' and month(inicial) = '" . $mes . "'");
	}

	/*public function esteAnno($anno) {
		return $this->find("order: month(inicial() asc", "conditions: year(inicial) = '" . $anno . "'", "group: month(inicial)");
	}*/

	public function hayEntradas($fecha) {
		return $this->find("order: inicial ASC", "conditions: inicial >= '" . $fecha .  "' and gestionado and entradas > 0");
	}
}