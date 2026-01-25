<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */
class EscuelaController extends AppController
{
	public function cursos()
	{
		$anno = (new Cursos)->getAnno();
		$this->curso = (new cursos)->buscar($anno);
		if ($this->curso) {
			$this->secciones = (new secciones)->find("order: activo,orden", "conditions: activo and nombre <> 'Presentación' and cursos_id = " . $this->curso->id);
			$this->presenta =  (new secciones)->find_first("conditions: nombre = 'Presentación' and cursos_id = " . $this->curso->id);
		} else {
			$this->anno = $anno;
		}

		View::template("inner-page");
	}

	public function seccion($idSeccion)
	{
		$this->seccion = (new secciones)->find("conditions: id = " . $idSeccion)[0];
		if ($this->seccion) {
			$this->talleres = (new talleres)->find("order: orden", "conditions: activo and secciones_id = " . $idSeccion);
			$this->curso = (new cursos)->find("conditions: id = " . $this->seccion->cursos_id)[0];
		};

		View::template("inner-page");
	}

	public function taller($idTaller)
	{
		$this->taller = (new talleres)->find("conditions: id = " . $idTaller)[0];
		if ($this->taller) {
			$this->seccion = (new secciones)->find("conditions: id = " . $this->taller->secciones_id)[0];
			$this->curso = (new cursos)->find("conditions: id = " . $this->seccion->cursos_id)[0];
		};

		View::template("details-page");
	}

	public function precios($anno)
	{
		$this->curso = (new cursos)->buscar($anno);
		View::template("details-page");
	}

	public function inscripcion($anno)
	{
		$this->curso = (new cursos)->buscar($anno);
		View::template("details-page");
	}

	/* public function enviaFicha() {
		if (Input::hasPost("frmAnno")) {
			$this->curso = (new cursos)->buscar(Input::post("frmAnno"));
			View::template(NULL);
		} else {
			Router::to(array("action:" => "cursos"));
		}
	} */

	public function lecturaTXT($cFile)
	{
		$myfile = fopen(FILE_PATH . "files/" . $cFile, "r") or die("Unable to open file!");

		// Read one line until end-of-file
		$cadenas = array();
		$counter = 0;
		while (!feof($myfile)) {
			$cadenas[$counter++] = fgets($myfile);
		}
		fclose($myfile);

		$arrlength = count($cadenas);
		$texto = "<div class='modal-content'>";
		$mode = 9;

		for ($x = 0; $x < $arrlength; $x++) {
			$cadenas[$x] = utf8_encode(rtrim($cadenas[$x]));
			if (strlen($cadenas[$x]) > 0) {
				if ($cadenas[$x] == "<lines>") {
					if ($mode == 1) {
						$texto .= "</p>\n";
					} elseif ($mode == 2) {
						$texto .= "</ul>\n";
					}
					$mode = 0;
				} elseif ($cadenas[$x] == "<info>") {
					$mode = 1;
					$texto .= "<p>\n";
				} elseif ($cadenas[$x] == "<list>") {
					if ($mode == 2) {
						$texto .= "</ul>\n";
						$mode = 9;
					} else {
						$texto .= "<ul>";
						$mode = 2;
					}
				} elseif ($cadenas[$x] == "<header>") {
					$mode = 3;
				} elseif ($cadenas[$x] == "<title>") {
					$mode = 4;
				} elseif ($cadenas[$x] == "<body>") {
					$texto .= "<div class='modal-body text-left'>\n";
				} elseif ($cadenas[$x] == "</body>") {
					$texto .= "</div>\n";
				} else {
					switch ($mode) {
						case 0:
							$texto .= "<p>" . $cadenas[$x] . "</p>\n";
							break;
						case 1:
							$texto .= $cadenas[$x] . "<br />\n";
							break;
						case 2:
							$texto .= "\t<li style='margin-left: 15px;'>" . $cadenas[$x] . "</li>\n";
							break;
						case 3:
							if (strlen($cadenas[$x]) > 30) {
								$tag = "h5";
							} else {
								$tag = "h4";
							}
							$texto .= "<div class='modal-header bg-info'><" . $tag . " class='modal-title'>";
							$texto .=  $cadenas[$x] . "</" . $tag . "><button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='close'>&times;</button></div>";
							break;
						case 4:
							$texto .=  "<h3>" . $cadenas[$x] . "</h3>\n";
							break;
						case 9:
							$texto .= $cadenas[$x] . "\n";
							break;
					}
				}
			} else {
				$texto .= "<br />";
			}
		}

		if ($mode == 1) {
			$texto .= "</p>\n";
		}
		$texto .= "<div class='modal-footer'><button type='button' class='btn-close' data-bs-dismiss='modal'>Cerrar</button></div></div>";
		View::select(NULL, NULL);
		echo $texto;
	}
}
