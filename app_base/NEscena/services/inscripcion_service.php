<?php
namespace Services;

use FPDF;
use Varios;
use Load;
use Logger;
use Secciones;
use Talleres;
use TallerAlumno;

require_once VENDOR_PATH . "fpdf/fpdf.php";

class InscripcionPdfService extends FPDF
{
    private $anno;
    private $idCurso;
    private $alumno;
    
    public function __construct($anno, $idCurso, $alumno)
    {
        parent::__construct();
        $this->anno = $anno;
        $this->idCurso = $idCurso;
        $this->alumno = $alumno;
    }
    
	function Header() {
	    // Logo
	    $this->Image(FILE_PATH . 'img/LogoNuevaEscena.jpg',10,8,24);

	    // Arial bold 15
	    $this->SetFont('Arial','',14);

	    // Movernos a la derecha
	    $this->SetXY(130, 20);

	    // Título
	    $this->Cell(30,5,utf8_decode('COMPAÑÍA DE TEATRO "NUEVA ESCENA"'),0,1,'C');

		$this->SetX(130);
	    $this->SetFont('Arial','',10);
	    $this->SetTextColor(0,0,255);
	    $this->Cell(30,5,'www.nuevaescenateatro.com',0,1,'C');
		$this->SetX(130);
	    $this->Cell(30,5,'info@nuevaescenateatro.com',0,1,'C');
	    $this->SetTextColor(0);
		$this->SetX(130);
	    $this->Cell(30,5,'Tlf: 616 723 219',0,0,'C');

		// Salto de línea
	    $this->Ln(30);
	}

	// Pie de página
	function Footer() {
	    // Posición: a 1,5 cm del final
	    $this->SetY(-15);

	    // Arial italic 8
	    $this->SetFont('Arial','I',8);

	    // Número de página
	    $this->Cell(0,10,utf8_decode('Página ').$this->PageNo().'/{nb}',0,0,'C');
	}

    //MultiCell with bullet
    function MultiCellBlt($w, $h, $blt, $txt, $border=0, $align='J', $fill=false) {
        //Get bullet width including margins
        $blt_width = $this->GetStringWidth($blt)+$this->cMargin*2;

        //Save x
        $bak_x = $this->x;

        //Output bullet
        $this->Cell($blt_width,$h,$blt,0,'',$fill);

        //Output text
        $this->MultiCell($w-$blt_width,$h,$txt,$border,$align,$fill);

        //Restore x
        $this->x = $bak_x;
    }
    
    public function generar()
    {
        $this->AliasNbPages();
        $this->AddPage();
        
        // Pongo el recuadro informativo
        $this->SetFont('Arial','',14);
        $this->SetX(30);
        $this->MultiCell(150,6,'ESCUELA DE TEATRO "NUEVA ESCENA"' . chr(10) . 'CURSO REGULAR ' . $this->anno . "/" . sprintf('%02u',$this->anno+1-2000) . chr(10) . utf8_decode('FICHA DE INSCRIPCIÓN'),1,'C');

        $this->agregarDatosPersonales();
        $this->agregarTalleres();
        
        $file = tempnam(FILE_PATH . 'temp', 'FichaCurso_');
        rename($file, $file.'.pdf');
        $file .= '.pdf';
        
        $this->Output($file, 'F');
        return $file;
    }
    
    private function breakLine($texto, $chars)
    {
        if (strpos($texto, " ")+0 == 0) {
		    return ($texto);
	    }

        $pos = 0;

        while (strlen($texto) > $chars) {
            // Pillo los caracteres pedidos
            $preString = substr($texto,0,$chars);

            // Y marco los que sobran
            $resto = substr($texto,$chars);

            // Busco un espacio en blanco en los caracteres pedidos
            $len = strrpos($preString," ");

            // Guardo la cadena
            $posString[$pos++] = substr($preString,0,$len);
            $texto = substr($preString,$len+1) . $resto;
        }

        $posString[$pos] = $texto;

	    return ($posString);
    }
    
    private function agregarDatosPersonales()
    {
        // Datos Alumno
        $this->SetY(100);
        $this->SetFont('Arial','B',12);
        $this->Cell(80,8,'DATOS PERSONALES DEL ALUMNO:',0,1);
        $this->SetFont('Arial','',12);
        $this->Cell(50,8,'Nombre y Apellidos:',0,0);
        $this->Cell(0,8,utf8_decode($this->alumno->Nombre),0,1);
        $this->Cell(50,8,utf8_decode('Dirección:'),0,0);
        $this->Cell(0,8,utf8_decode($this->alumno->Direccion),0,1);
        $this->Cell(50,8,'Localidad:',0,0);
        $this->Cell(0,8,utf8_decode($this->alumno->Localidad),0,1);
        $this->Cell(50,8,'Provincia:',0,0);
        $this->Cell(0,8,utf8_decode($this->alumno->Provincia),0,1);
        $this->Cell(50,8,utf8_decode('Código Postal:'),0,0);
        $this->Cell(0,8,$this->alumno->CodPostal,0,1);
        $this->Cell(50,8,utf8_decode('Teléfono Fijo:'),0,0);
        $this->Cell(0,8,$this->alumno->TelFijo,0,1);
        $this->Cell(50,8,utf8_decode('Teléfono Móvil:'),0,0);
        $this->Cell(0,8,$this->alumno->TelMovil,0,1);
        $this->Cell(50,8,'Fecha de Nacimiento:',0,0);
        $this->Cell(0,8,Varios::date2mysql($this->alumno->FechaNacimiento),0,1);
        $this->Cell(50,8,'D.N.I.: ',0,0);
        $this->Cell(0,8,$this->alumno->NIF,0,1);
        $this->Cell(50,8,utf8_decode('Correo Electrónico:'),0,0);
        $this->Cell(0,8,$this->alumno->email,0,1);

        /* 
        $this->Ln(4);
        $this->SetFont('Arial','B',12);
        $this->Cell(80,8,'DATOS BANCARIOS PARA EL COBRO DE LAS MENSUALIDADES:',0,1);
        $this->SetFont('Arial','',12);
        $this->Cell(50,8,'Titular de la Cuenta:',0,0);
        $this->Cell(0,8,utf8_decode($this->alumno->TitularIBAN),0,1);
        $this->Cell(50,8,'NIF/CIF:',0,0);
        $this->Cell(0,8,$this->alumno->CIFTitular,0,1);
        $this->Cell(50,8,'IBAN:',0,0);
        $this->Cell(0,8,$this->alumno->IBAN,0,1);
        */

        $this->Ln(4);
        $this->SetFont('Arial','B',12);
        $this->Cell(80,8,'PARA MENORES DE EDAD:',0,1);
        $this->SetFont('Arial','',12);
        $this->Cell(70,8,'Nombre del Padre/Madre/Tutor:',0,0);
        $this->Cell(0,8,utf8_decode($this->alumno->NomTutor),0,1);
        $this->Cell(50,8,utf8_decode('Teléfonos de contacto:'),0,0);
        $this->Cell(0,8,$this->alumno->TelTutor,0,1);
        $this->Cell(50,8,utf8_decode('Correo Electrónico:'),0,0);
        $this->Cell(0,8,$this->alumno->EmailTutor,0,1);

        $this->AddPage();
    }
    
    private function agregarTalleres()
    {
        $this->Cell(50,8,'GRUPO EN EL QUE SE MATRICULA:',0,1);
        $this->SetX(20);

        $edades = array("Niños y Niñas de Educación Primaria", "Alumnos de ESO y BACHILLERATO", "Jóvenes y Adultos", "Todas las edades", "Mayores de 65 años y personas con movilidad reducida");
        $semana = array("Lunes","Martes","Miércoles","Jueves","Viernes", "Sábado");

        Load::Models("talleres");
        Load::Models("secciones");

        $cursoRegular = (new Talleres)->find("conditions: cursos_id=" . $this->idCurso . " and pago and activo and profesor is not null", "group: secciones_id", "columns: secciones_id");

        if (!$cursoRegular) {
            echo "<h3>ERROR: No hay talleres en este curso</h3>";
        } else {
            foreach ($cursoRegular as $bloque) {
                $seccion = (new Secciones)->find("conditions: id = " . $bloque->secciones_id, "columns: nombre")[0];
                $talleres = (new Talleres)->find("order: orden","conditions: activo and secciones_id = " . $bloque->secciones_id);

                $this->SetFont('Arial','B',14);

                $this->Cell(160,8,strtoupper(utf8_decode($seccion->nombre)),0,1);
                $this->SetX(20);

                foreach ($talleres as $taller) {
                    $horainicio =  strtotime($taller->horaInicio);
                    $horafin =  strtotime($taller->horaFin);
                    $diasemana = $semana[$taller->diasSemana];
                    setlocale(LC_TIME, "es", "es_ES");

                    $horario = $diasemana . ", de " . strftime('%H,%M', $horainicio) . " a " . strftime('%H,%M', $horafin) . " h.";
                    //$texto = utf8_decode($taller->nombre . ": " . $edades[$taller->edad] . ". " . $horario);
                    $texto = utf8_decode($taller->nombre . " (" . $horario . ")");

                    $this->SetFont('Arial','',10);
                    $lineas = $this->breakLine($texto,100);

                    if (count($lineas) > 1) {
                        $this->Cell(160,8,$lineas[0],0,0);
                    } else {
                        $this->Cell(160,8,$texto,0,0);
                    }
Logger::info("Curso Regular: Intentamos matricular a " . $this->alumno->id . " en el taller " . $taller->id);
                    if ((new TallerAlumno)->exists("alumnos_id=" . $this->alumno->id . " and talleres_id=" . $taller->id)) {
                        // Buscamos el taller
Logger::info("Curso Regular: Matriculamos a " . $this->alumno->id . " en el taller " . $taller->id);
                        $this->Cell(5,8,"X",1,1);
                    } else {
                        $this->Cell(5,8," ",1,1);
                    }

                    $this->SetX(20);

                    if (count($lineas) > 1) {
                        for ($x = 1; $x < count($lineas); $x++) {
                            $this->Cell(160,8,$lineas[$x],0,1);
                            $this->SetX(20);
                        }
                    }
                }
            }
        }

        $cursoNoRegular = (new Talleres)->find("conditions: cursos_id=" . $this->idCurso . " and pago > 1 and activo and profesor is not null", "group: secciones_id", "columns: secciones_id");

        if ($cursoNoRegular) {
            foreach ($cursoRegular as $bloque) {
                $seccion = (new Secciones)->find("conditions: id = " . $bloque->secciones_id, "columns: nombre")[0];
                $talleres = (new Talleres)->find("order: orden","conditions: activo and secciones_id = " . $bloque->secciones_id);

                $this->SetFont('Arial','B',14);
                $this->Cell(160,8,strtoupper($seccion->nombre),0,1);
                $this->SetX(20);

                foreach ($talleres as $taller) {
                    $horainicio =  strtotime($taller->horaInicio);
                    $horafin =  strtotime($taller->horaFin);
                    $diasemana = $semana[$taller->diasSemana];

                    setlocale(LC_TIME, "es", "es_ES");

                    $horario = "(Fechas y horarios a concretar)";

                    //$texto = ucWords($taller->nombre . ": " . $edades[$taller->edad] . ". " . $horario);
                    $texto = utf8_decode($taller->nombre . " (" . $horario . ")");

                    $this->SetFont('Arial','',10);

                    $lineas = $this->breakLine($texto,100);

                    if (count($lineas) > 1) {
                        $this->Cell(160,8,$lineas[0],0,0);
                    } else {
                        $this->Cell(160,8,$texto,0,0);
                    }
Logger::info("Monográficos: Intentamos matricular a " . $this->alumno->id . " en el taller " . $taller->id);
                    if ((new TallerAlumno)->exists("alumnos_id=" . $this->alumno->id . " and talleres_id=" . $taller->id)) {
Logger::info("Monográficos: Matriculamos a " . $this->alumno->id . " en el taller " . $taller->id);
                        $this->Cell(5,8,"X",1,1);
                    } else {
                        $this->Cell(5,8," ",1,1);
                    }

                    $this->SetX(20);

                    if (count($lineas) > 1) {
                        for ($x = 1; $x < count($lineas); $x++) {
                            $this->Cell(160,8,$lineas[$x],0,1);
                            $this->SetX(20);
                        }
                    }
                }
            }
        }

        // Salto de línea
        $this->SetFont('Arial','',12);
        $this->Ln(5);
        $this->Line($this->GetX(), $this->GetY(),$this->GetX()+190,$this->GetY());
        $this->Ln(5);
        $this->Cell(50,8,'ESTUDIOS REALIZADOS:',0,1);
        $this->MultiCell(0,8,utf8_decode($this->alumno->Educacion),0,1);
        $this->Cell(50,8,'EXPERIENCIA TEATRAL: ',0,1);
        $this->MultiCell(0,8,utf8_decode($this->alumno->Experiencia),0,1);
        $this->Cell(50,8,'OBSERVACIONES:',0,1);
        $this->MultiCell(0,8,utf8_decode($this->alumno->Observaciones),0,1);
        $this->Ln(5);
        $this->Cell(0,8,utf8_decode('(X) CONOZCO Y ACEPTO LAS NORMAS DE FUNCIONAMIENTO DE LA ESCUELA DE TEATRO'),0,1);
        $this->Cell(0,8,utf8_decode('     "NUEVA ESCENA"'),0,1);
        $this->Cell(0,8,utf8_decode('(X) CONOZCO Y ACEPTO LA POLÍTICA DE PRIVACIDAD DE DATOS PERSONALES DE LA'),0,1);
        $this->Cell(0,8,utf8_decode('     ESCUELA DE TEATRO "NUEVA ESCENA"'),0,1);

        //formatText(FILE_PATH . "files/normas.txt", $pdf);
        //formatText(FILE_PATH . "files/privado.txt", $pdf);
    }
}