<?php
class Alumnos extends ActiveRecord {
	function search($nif, $email) {
		$alumno = $this->find_first("conditions: NIF = '" . strtoupper($nif) . "'");

		if ($alumno === false) {
			$alumno = $this->find_first("conditions: email = '" . strtolower($email) . "'");
		}

		return $alumno;
	}

  	public function getAlumnos($page, $ppage=20) {
		return $this->paginate("page: $page", "per_page: $ppage", "order: Nombre asc");
	}

	public function after_delete() {
		Flash::valid("Alumno $this->Nombre borrado.");
     }

	public function after_create() {
		Flash::valid("Alumno $this->Nombre añadido.");
     }

	public function after_update() {
		Flash::valid("Alumno $this->Nombre actualizado.");
     }

	public function before_save() {
		if (!preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$this->FechaNacimiento)) {
	        $this->FechaNacimiento=Varios::date2mysql($this->FechaNacimiento);
		}
	}

	/*public function getTalleres($idAlumno) {
		return $this->find_all_by_sql("select t2.alumnos_id as alumnos_id, t2.cursos_id as cursos_id, t2.secciones_id as secciones_id, t2.talleres_id as talleres_id, t3.anno, t1.Nombre as nombreTaller, t4.Nombre as nombreSeccion from tallerAlumno t2 inner join talleres t1 on t1.id = t2.talleres_id inner join cursos t3 on t3.id = t2.cursos_id inner join secciones t4 on t2.secciones_id = t4.id where t2.alumnos_id = " . $idAlumno);
	}*/

	public function CountCursoActual() {
		$curso = Load::model("cursos")->CursoActual();
		if ($curso) {
			return Load::model("tallerAlumno")->Count("cursos_id=".$curso->id);
		} else return 0;
	}
}