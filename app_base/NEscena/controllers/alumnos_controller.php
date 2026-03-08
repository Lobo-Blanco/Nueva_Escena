<?php
use Services\InscripcionPdfService;
use Services\MailService;

require_once APP_PATH . "services/inscripcion_service.php";
require_once APP_PATH . "services/mail_service.php";

/**
 * Controller por defecto si no se usa el routes
 *
 */
class AlumnosController extends AppController {
    public function inscripcion() {
    	// Si tenemos información del formulario
    	if (Input::hasPost("frmAnno")) {
            $this->anno = Input::Post("frmAnno");
	    	$this->idCurso = Load::Model("cursos")->buscar($this->anno)->id;

	    	// Cargo los datos del formulario del alumno
			foreach (Input::Post("alumno") as $key => $value) {
            	$alumnoWeb[$key] = $value;
	        }

            //$alumnoWeb['FechaNacimiento'] = Varios::date2mysql($alumnoWeb['FechaNacimiento']);

    		$this->alumno = Load::Model("alumnos")->search($alumnoWeb["NIF"], $alumnoWeb["email"]);

    		// Hemos encontrado un alumno
    		if ($this->alumno !== false) {
    			// Modificar (el año solo si no tiene ninguno)
				if (!Varios::isEmptyNumber($this->alumno->anno)) {
					$alumnoWeb['Anno'] = $this->anno;
				}
    			$this->alumno->update($alumnoWeb);

    			// Borro los talleres en los que estuviese matriculado ese curso
		    	Load::Model("tallerAlumno")->delete_all("alumnos_id=".$this->alumno->id." and cursos_id=".$this->idCurso);

    		// No hemos encontrado un alumno
       		} else {
       			//Dar de alta
       			$this->alumno = Load::Model("alumnos");
                $this->alumno->create($alumnoWeb);
    		}

			// Cargo los datos de los talleres
			foreach (Input::Post("talleres") as $seccion_id => $talleres_id) {
				foreach($talleres_id as $taller_id) {
					// Cada $key es un curso y su value es solo "X"
					$tallerAlumno = Load::Model("tallerAlumno");
					$tallerAlumno->alumnos_id = $this->alumno->id;
					$tallerAlumno->cursos_id = $this->idCurso;
					$tallerAlumno->secciones_id = $seccion_id;
					$tallerAlumno->talleres_id = $taller_id;
					$tallerAlumno->fecha = date("Y-m-d");

					// Lo matriculo en ese taller
					$tallerAlumno->create();
				}
			}

			// Generar PDF
            $pdfService = new InscripcionPdfService($this->anno, $this->idCurso, $this->alumno);
            $pdfFile = $pdfService->generar();
            
            // Enviar email
            $emailService = new MailService();
            $error = $emailService->enviarInscripcion($this->alumno, $pdfFile, $this->anno);

			// Limpiar archivo temporal
            @unlink($pdfFile);
            
			if ($error) {
				$this->error ="Inscripción no enviada. Si lo reintenta y no lo consigue, pongase en contacto con el Webmaster en la página WEB, sección contacto.";
			} else {
				$this->success = true;
			}

			//View::select('inscripcion/exito');
        }
	
        // Generamos el fichero PDF con la inscripción y enviamos correos
        // Ver views/alumnos/inscripcíon.phtml
		View::template("inner-page");
    }
}
