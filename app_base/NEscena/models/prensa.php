<?php
class Prensa extends ActiveRecord {
  	public function getPaginate($page, $ppage=20) {
		return $this->paginate("page: $page", "per_page: $ppage", "order: fecha desc");
	}

	public function after_delete() {
		@unlink(FILE_PATH . 'img/prensa/' . $this->enlaceinterno);
		Flash::valid("Recorte de prensa $this->titulo borrado.");
     }

	public function after_create() {
		Flash::valid("Recorte de prensa $this->titulo añadido.");
     }

	public function after_update() {
		Flash::valid("Recorte de prensa $this->titulo actualizado.");
     }

	public function before_save() {
		if (!preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$this->fecha)) {
    	    $this->fecha=Varios::date2mysql($this->fecha);
		}
	}

  	public function ultimos($cuantos) {
    	return $this->find("order: fecha desc", "limit: $cuantos");
	}
}