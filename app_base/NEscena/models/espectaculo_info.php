<?php
class espectaculo_info extends ActiveRecord {
    protected $source = 'espectaculos_info';
    public function documents($espectaculo_id) {
        return $this->find("espectaculos_id=$espectaculo_id");
    }
    
    public function after_delete() {
        @unlink(FILE_PATH . 'files/espectaculo/docs/' . $this->rutadoc);
    }

    public function show($id) {
        $datos = $this->find("conditions: espectaculo_id=" . $id);
        $info = "<div id=\"mas-info\" class=\"btn-toolbar\" role=\"toolbar\">";
        foreach ($datos as $value) {
            $info .= "<div class=\"btn-group me-2\" role=\"group\"><a href=\"".PUBLIC_PATH."files/espectaculo/docs/" . $value->rutadoc . "\" target=\"_blank\" role=\"button\" class=\"btn btn-info btn-xs\">$value->nombredoc</a></div>";
        }
        $info .= "</div>";
        $espectaculo = (new espectaculo)->find($id);
        return Array("titulo" => "Documentos del espectáculo \"" . $espectaculo->titulo . "\"<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\" aria-label=\"Close\">&times;</button>", "info" => $info);
    }

    public function setDocument($espectaculo_id, $typeDocument, $pathDocument = null) {
        $record = $this->find_first("espectaculo_id=" . $espectaculo_id . " and nombredoc=\"$typeDocument\"");

        if (!($record == null)) {
            if ($pathDocument == null) {
                $return = $record->delete();
            } else {
                @unlink(FILE_PATH . 'files/espectaculo/docs/' . $record->rutadoc);
                $record->rutadoc = $pathDocument;
                $return = $record->update();
            }
        } else {
            if (!($pathDocument == null)) {
                $record = new espectaculo_info;
                $record->espectaculo_id = $espectaculo_id;
                $record->nombredoc = $typeDocument;
                $record->rutadoc = $pathDocument;
                $return = $record->create();
            }
        }

        return $return;
    }

    public function getDocument($espectaculo, $typeDocument) {
        $record = $this->find_first("espectaculo_id=". $espectaculo->id . " and nombredoc=\"$typeDocument\"");

        if (!($record == null)) {
            $return = $record->rutadoc;
        } else {
            if ($typeDocument == "Cartel") {
                if (Varios::isEmptyString($espectaculo->imagen)) {
                    $return = null;
                } else {
                    $return = $espectaculo->imagen;
                    $espectaculo->imagen = "";
                    $espectaculo->update();
                    $this->setDocument($espectaculo->id, $typeDocument, $return);
                }
            } elseif ($typeDocument == "Flyer") {
                if (Varios::isEmptyString($espectaculo->flyer)) {
                    $return = null;
                } else {
                    $return = $espectaculo->flyer;
                    $espectaculo->flyer = "";
                    $espectaculo->update();
                    $this->setDocument($espectaculo->id, $typeDocument, $return);
                }
            }
        }

        return $return;
    }
}
?>