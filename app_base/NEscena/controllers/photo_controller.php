<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */
class PhotoController extends AppController
{

    public function contacto() {
        View::template(null);
    }

    public function imageList() {
        $ficheros = $this->getFiles(FILE_PATH . "img/galerias/carrusel/*");
        if (Count($ficheros) == 0) {
            $ficheros = $this->getFiles(FILE_PATH . "img/galerias/*");
        }
        echo implode("|", $ficheros);
        View::select(null,null);
    }

    public function getFiles($path) {
        static $files = array();

//echo "El path es " . $path . "<br>";
        $directorio = glob($path, GLOB_NOSORT);
//echo print_r($directorio, true) . "<br>";
        $excluir = false;
        foreach ($directorio as $file) {
            if (basename($file) === "excluir.txt") {
                $excluir = true;
                break;
            }
        }
        if (!$excluir) {
            foreach ($directorio as $file) {
                if ('.' != basename($file) && '..' != basename($file)) {
                    if (is_dir($file) && substr($file,0,1) != "$") {
                        //echo $file . " es un directorio<br>";
                        $this->getFiles($file."/*");
                    } else {
                        $path = substr(dirname($file), strlen(FILE_PATH));
                        $file = ($path . "/" . basename($file));
                        //$file = utf8_encode($path . "/" . basename($file));
                        //echo $file . " es un fichero<br>";
                        //$path = substr(dirname($file), strlen(LOCAL_PATH));
                        if ($this->is_image($file)) {
                            $files[] = $file;
                        }
                    }
                }
            }
        } else {
             //echo "path " . $path . " excluido<br>";
        }
        //echo "Saliendo path " . $path . "<br>";
        return $files;
    }

    public function is_image($path) {
        $a = getimagesize($path);
        $image_type = $a[2];

        if(in_array($image_type , array(IMAGETYPE_GIF , IMAGETYPE_JPEG ,IMAGETYPE_PNG , IMAGETYPE_BMP))) {
            return true;
        }
        return false;
    }
}