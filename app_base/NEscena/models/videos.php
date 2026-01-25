<?php
class Videos extends ActiveRecord {
    public function initialize() {
        $this->belongs_to('galerias');
    }

  	public function getPaginate($page, $ppage=20) {
		return $this->paginate("page: $page", "per_page: $ppage", "order: (NOT activo), titulo ASC");
	}

	public function anno($anno, $limit=0) {
		if ($limit == 0) {
			return $this->find("conditions: activo = 1 and anno = $anno", "order: id DESC");
		} else {
			return $this->find_first("conditions: activo = 1 and anno = $anno", "order: id DESC");
		}
	}

	public function ruta($ruta) {
        if (substr($ruta,0,4) == "http") {
            return $ruta;
        } else {
            return PUBLIC_PATH . "files/videos/$ruta";
        }
	}
}