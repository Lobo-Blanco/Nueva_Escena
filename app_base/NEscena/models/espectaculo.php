<?php
class Espectaculo extends ActiveRecord {
	protected $source = 'espectaculos';
    public function initialize() {
        $this->belongs_to('galerias');
    }

  	public function getPaginate($page, $ppage=20) {
		return $this->paginate("page: $page", "per_page: $ppage", "order: (NOT actual), titulo ASC");
	}

	public function actuales($actual) {
    	return $this->find("conditions: actual = " . ($actual ? 1 : 0 ));
	}

	public function modo($modo, $limit=0) {
		if ($limit == 0) {
			return $this->find("conditions: actual = 1 and modo = $modo", "order: id DESC");
		} else {
			return $this->find_first("conditions: actual = 1 and modo = $modo", "order: id DESC");
		}
	}

	public function after_delete() {
		@unlink(FILE_PATH . 'img/espectaculo/' . $this->imagen);
		//@unlink(FILE_PATH . 'files/espectaculo/docs/' . $this->flyer);
		$datos = (New espectaculo_info)->find("conditions: espectaculo_id=$this->id");
		foreach ($datos as $value) {
			$value->delete();
		}

		// 
		if ($this->galerias_id > 0 ) {
			if ($galeria = (new galerias)->find($this->galerias_id)) {
				$galeria->activo=0;
				$galeria->save();
			}
		}

		Flash::valid("Espectáculo $this->titulo borrado.");
     }

	public function after_create() {
		Flash::valid("Espectáculo $this->titulo añadido.");
     }

	public function after_update() {
		Flash::valid("Espectáculo $this->titulo actualizado.");
     }

	public function before_validation() {
		//if ($this->imagen == null) { $this->imagen = 'x'; }
		//if ($this->flyer == null) { $this->flyer = 'x'; }
	}

	public function before_save() {
		if ($this->galerias_id == "") { $this->galerias_id = 0; }
	    $this->actual = $this->actual ? 1 : 0;
	}

    public function setImagen($add=true) {
    	if ($add === false) {
			if ((new espectaculo_info)->setDocument($this->id, "Cartel")) {
			//if (@unlink(FILE_PATH . 'img/espectaculo/' . $this->imagen)) {
	        //    $this->imagen = "";
	            Flash::valid('Foto del espectaculo eliminada...!!!');
	            return true;
	        } else {
	            Flash::warning('Foto del espectaculo NO eliminada...!!!');
	            return false;
	        }
    	} else {
	        $imagen = Upload::factory('ficheroImagen', 'image');
	        $imagen->setExtensions(array('jpg', 'png', 'gif'));//le asignamos las extensiones a permitir
	        $imagen->setPath(FILE_PATH . "img/espectaculo");
	        $nombre = date('is') . $_FILES['ficheroImagen']['name'];
	        if ($imagen->save(pathinfo($nombre,PATHINFO_FILENAME))) {
				(new espectaculo_info)->setDocument($this->id, "Cartel", $nombre);
	            //$this->imagen = $nombre;
	            Flash::valid("Imágen guardada con el nombre: $nombre");
	            return true;
	        } else {
	            return false;
	        }
   		}
    }

    public function setFlyer($add=true) {
    	if ($add === false) {
			if ((new espectaculo_info)->setDocument($this->id, "Flyer")) {
	        //if (@unlink(FILE_PATH . "files/espectaculo/docs/" . $this->flyer)) {
	        //    $this->flyer = "";
	            Flash::valid('Flyer del espectaculo eliminado...!!!');
	            return true;
	        } else {
	            Flash::warning('Flyer del espectaculo NO eliminado...!!!');
				return false;
	        }
    	} else {
	        $flyer = Upload::factory('ficheroFlyer', 'file');
	        $flyer->setPath(FILE_PATH . "files/espectaculo/docs");
	        $nombre = date('is') . $_FILES['ficheroFlyer']['name'];
	        if ($flyer->save(pathinfo($nombre,PATHINFO_FILENAME))) {
				(new espectaculo_info)->setDocument($this->id, "Flyer", $nombre);
	            //$this->flyer = $nombre;
	            Flash::valid("Flyer guardado con el nombre: $nombre");
	        }
		}
    }
}