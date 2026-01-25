<?php

/**
 * Controller de espectáculos
 *
 */
class VideosController extends AppController {
	public function index() {
		$this->listar = (new Videos)->distinct("anno");

		View::template("inner-page");
	}

	public function relacion($cuales) {
		$this->listar = (new Videos)->anno($cuales);
		$this->anno = $cuales;

		View::template("inner-page");
	}
}
