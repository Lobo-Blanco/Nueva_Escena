<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */
class FilesController extends AppController {
	protected function before_filter() {
		View::select(NULL, NULL);
  } 

  public function espectaculo($directorio, $fichero) {
    	Flash::error("Fichero: " . $fichero . " no existe.");
  }

  public function escuela($directorio, $fichero) {
  	Flash::error("Fichero: " . $fichero . " no existe.");
  }

  public function director($directorio, $fichero) {
  	Flash::error("Fichero: " . $fichero . " no existe.");
  }
}
