<?
class Carrusel extends ActiveRecord {
  	public function getCarrusel($page, $ppage=20) {
		return $this->paginate("page: $page", "per_page: $ppage", "order: id desc");
	}

	public function after_delete() {
		Flash::valid("Frase borrada.");
     }

	public function after_create() {
		Flash::valid("Frase añadida.");
     }

	public function after_update() {
		Flash::valid("Frase actualizada.");
     }
}