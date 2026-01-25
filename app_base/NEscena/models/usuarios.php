<?php
class Usuarios extends ActiveRecord{
    public function getByLogin($login) {
        return $this->find_first("conditions: coduser='" . $login . "'");
    }

	public function getUsuarios($page, $ppage=20) {
		return $this->paginate("page: $page", "per_page: $ppage", "order: nombre desc");
	}

	public function after_delete() {
		Flash::valid("Usuario $this->nombre borrado.");
     }

	public function after_create() {
		Flash::valid("Usuario $this->nombre añadido.");
     }

	public function after_update() {
		Flash::valid("Usuario $this->nombre actualizado.");
     }
}
?>
