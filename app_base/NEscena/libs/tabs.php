<?php
class Tabs{
    /**
     *Tabs clasicas
     */
    public static function open($data){
        //static $sw = true;
        $code = '';

        //$code = "<html><head>".PHP_EOL;
        //$code .= '<link href="http://localhost:8080/Kumbia/NEscena/public/css/borrar/lib/w3.css" rel="stylesheet" type="text/css" media="screen" />';
        //if($sw){
        //    $code = self::js();
        //    $sw=false;
        //}
        //$code .= "</head><body>".PHP_EOL;

        $code .= '<ul class="nav nav-tabs">'.PHP_EOL;
        $first = true;
        foreach($data as $key => $value){
            $code .= '<li';
            if ($first) {
                $code .= ' class="active"';
                $first = false;
            }
            $code .= '><a data-toggle="tab" href="#tab' . $key . '">' . $value['title'] . '</a></li>'.PHP_EOL;
        }
        $code .= '</ul>'.PHP_EOL;
        $first = true;
        $code .= '<div class="tab-content">'.PHP_EOL;
        foreach($data as $key => $value){
            $code .= '<div id="tab' . $key . '" class="tab-pane fade';
            if ($first) {
                $code .= ' in active">' . PHP_EOL;
                $first = false;
            } else {
                $code .= '">' .PHP_EOL;
            }
            //$code .= '<h2>' . $value['title'] . '</h2>'.PHP_EOL;
            ob_start();
            View::partial($value['partial'], false, array('parameters' => $value['parameters']));
            $code .=  ob_get_clean().PHP_EOL;
            $code .= '</div>'.PHP_EOL;
        }
        $code .= '</div>'.PHP_EOL;

        //$code .= "</body></html>";
        return $code;
    }
}
?>