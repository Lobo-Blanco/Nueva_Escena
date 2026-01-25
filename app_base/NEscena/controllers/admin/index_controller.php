<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */

/**
* Carga del modelo carrusel...
*/

class IndexController extends AdminController {
    public function index() {
        View::select(NULL, "admin");
	}
}