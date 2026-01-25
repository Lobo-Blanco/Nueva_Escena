<?php
class TallerAlumno extends ActiveRecord {
    public function initialize() {
        $this->belongs_to('secciones');
        $this->belongs_to('talleres');
        $this->belongs_to('cursos');
        $this->belongs_to('alumnos');
    }
}