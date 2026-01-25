<?php

/**
 * Controller de espectáculos
 *
 */
class EspectaculosController extends AppController {
	public function relacion($cuales) {
		$this->listar = (new Espectaculo)->modo($cuales);
		$this->modo = $cuales;

		View::template("inner-page");
	}

	public function masinfo($id)
	{
		$this->data = (new espectaculo_info)->show($id);
		View::select(NULL,"json");
	}

	public function ver($id) {
    	//Load::Model("espectaculo");
		$this->espectaculo = (new Espectaculo)->find($id);

		if (!$this->espectaculo) {
			View::template("default");
			View::select(NULL);
		}
	}
}
