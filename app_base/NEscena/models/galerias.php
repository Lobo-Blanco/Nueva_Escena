<?php
class Galerias extends ActiveRecord {
    public function getGalerias($page, $ppage=20) {
        return $this->paginate("page: $page", "per_page: $ppage", "order: (NOT activo), id desc");
    }

	public function listar($tipo) {
		return $this->find("conditions: activo and tipo IN ($tipo)");
	}

    public function after_delete() {
        $path = FILE_PATH . "galerias/galeria" . Varios::zerofill($this->id, 4);
        if ($this->tipo == "i" or $this->tipo == "iv") {
            Varios::DirectoryDelete($path . "/imagen");
        }
        if ($this->tipo == "v" or $this->tipo == "iv") {
            Varios::DirectoryDelete($path . "/video");
        }
        if (!is_dir($path . "/imagen") && !is_dir($path . "/video")) {
            @rmdir($path);
        }

        // Verificar si algún espectáculo la referencia
        $espectaculos = (new espectaculo)->find("conditions: galerias_id = $this->id");

        if ($espectaculos) {
            foreach ($espectaculos as $item) {
                $item->galerias_id = 0;
                $item->save();
            }
        }

        Flash::valid("Galeria borrada.");
    }

    public function after_create() {
        $path = FILE_PATH . "galerias/galeria" . Varios::zerofill($this->id, 4);
        @mkdir($path);
        if ($this->tipo == "i" or $this->tipo == "iv") {
            @mkdir($path . "/imagen");
        }
        if ($this->tipo == "v" or $this->tipo == "iv") {
            @mkdir($path . "/video");
        }
        Flash::valid("Galeria añadida.");
    }

    public function after_update() {
        Flash::valid("Galeria actualizada.");
    }

    public function before_save() {
        $this->activo = $this->activo ? 1 : 0;
    }
}