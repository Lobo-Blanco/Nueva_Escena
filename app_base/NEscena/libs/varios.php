<?php
class Varios {
	public static function breakLine($texto) {
		if (strpos($texto, " ")+0 == 0) {
			return ($texto);
		}

		$middle = ceil(strlen($texto)/2);
		$next = strpos(substr($texto,$middle-1), " ")+0;
		$prev = $middle-strrpos(substr($texto,0,$middle-1), " ")+0;

		if($prev<$next || $next==0) {
			$sep = strrpos(substr($texto,0,$middle), " ");
		} else {
			$sep = $middle+strpos(substr($texto,$middle), " ");
		}
		return (substr($texto,0,$sep)."</br>".substr($texto,$sep+1));
	}

	public static function DirectoryDelete($dir) {
	    if(!$dh = @opendir($dir)) return false;
	    while (false !== ($obj = readdir($dh))) {
        	if($obj=='.' || $obj=='..') continue;
        	if (!@unlink($dir.'/'.$obj)) DirectoryDelete($dir.'/'.$obj);
    	}
    	closedir($dh);
    	return rmdir($dir);
	}

	public static function diverse_array($vector) {
    	$result = array();
    	foreach($vector as $key1 => $value1)
        	foreach($value1 as $key2 => $value2)
            	$result[$key2][$key1] = $value2;
    	return $result;
	}

	public static function zerofill($valor, $longitud){
		$res = str_pad(strval($valor), $longitud, '0', STR_PAD_LEFT);
		return $res;
	}

	public static function date2mysql($y){
		if (isset($y) && $y <> "") {
			$data_inverter = explode("-",$y);
			if (count($data_inverter) < 3) {
				$data_inverter = explode("/",$y);
			}
			$x = $data_inverter[2].'-'. $data_inverter[1].'-'. $data_inverter[0];
		} else {
			$x = NULL;
		}
    	return $x;
	}

	public static function limpiaNombre($s) {
		$s = preg_replace('/[áàâãªä@]/','a',$s);
		$s = preg_replace('/[ÁÀÂÃÄ]/','A',$s);
		$s = preg_replace('/[éèêë]/','e',$s);
		$s = preg_replace('/[ÉÈÊË]/','E',$s);
		$s = preg_replace('/[íìîï]/','i',$s);
		$s = preg_replace('/[ÍÌÎÏ]/','I',$s);
		$s = preg_replace('/[óòôõºö]/','o',$s);
		$s = preg_replace('/[ÓÒÔÕÖ]/','O',$s);
		$s = preg_replace('/[úùûü]/','u',$s);
		$s = preg_replace('/[ÚÙÛÜ]/','U',$s);
		$s = str_replace('[¿?\]','_',$s);
		$s = str_replace(' ','-',$s);
		$s = str_replace('ç','c',$s);
		$s = str_replace('Ç','C',$s);
		$s = str_replace('ñ','n',$s);
		$s = str_replace('Ñ','N',$s);
		//para ampliar los caracteres a reemplazar agregar lineas de este tipo:
		//$s = str_replace('caracter-que-queremos-cambiar','caracter-por-el-cual-lo-vamos-a-cambiar',$s);
		return $s;
	}

	public static function cleanUri($URI) {
		$param = explode("/../", str_replace("\\", "/", $URI));
		return substr($param[0],0,strrpos($param[0],"/")) . "/" . $param[1];	}

	public static function remoteFileExists($url) {
		$curl = curl_init($url);

    	//don't fetch the actual page, you only want to check the connection is ok
		curl_setopt($curl, CURLOPT_NOBODY, true);

    	//do request
		$result = curl_exec($curl);

		$ret = false;

    	//if request did not fail
		if ($result !== false) {
        //if request was ok, check response code
			$statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

			if ($statusCode == 200) {
				$ret = true;
			}
		}

		curl_close($curl);

		return $ret;
	}

	public static function filedata($path) {
        // Vaciamos la caché de lectura de disco
        clearstatcache();
        // Comprobamos si el fichero existe
        //$data["exists"] = is_file($path);
        // Comprobamos si el fichero es escribible
        //$data["writable"] = is_writable($path);
        // Leemos los permisos del fichero
        //$data["chmod"] = ($data["exists"] ? substr(sprintf("%o", fileperms($path)), -4) : FALSE);
        // Extraemos la extensión, un sólo paso
        $data["ext"] = substr(strrchr($path, "."),1);
        // Primer paso de lectura de ruta
        $data["path"] = array_shift(explode(".".$data["ext"],$path));
        // Primer paso de lectura de nombre
        $data["name"] = array_pop(explode("/",$data["path"]));
        // Ajustamos nombre a FALSE si está vacio
        $data["name"] = ($data["name"] ? $data["name"] : FALSE);
        // Ajustamos la ruta a FALSE si está vacia
        $data["path"] = ($data["exists"] ? ($data["name"] ? realpath(array_shift(explode($data["name"],$data["path"]))) : realpath(array_shift(explode($data["ext"],$data["path"])))) : ($data["name"] ? array_shift(explode($data["name"],$data["path"])) : ($data["ext"] ? array_shift(explode($data["ext"],$data["path"])) : rtrim($data["path"],"/")))) ;
        // Ajustamos el nombre a FALSE si está vacio o a su valor en caso contrario
        $data["filename"] = (($data["name"] OR $data["ext"]) ? $data["name"].($data["ext"] ? "." : "").$data["ext"] : FALSE);
        // Devolvemos los resultados
        return $data;
	}

	public static function NumberToText($valor, $desc_moneda = "", $sep = "y", $desc_decimal = "") {
		$arr = explode(".", $valor);
		$entero = $arr[0];
		if (isset($arr[1])) {
			$decimos = strlen($arr[1]) == 1 ? $arr[1] . '0' : $arr[1];
		}
   
		$fmt = new NumberFormatter('es', \NumberFormatter::SPELLOUT);
		if (is_array($arr)) {
			//$num_word = ($arr[0]>=1000000 && isset($desc_moneda)) ? "{$fmt->format($entero)} de $desc_moneda" : "{$fmt->format($entero)} $desc_moneda";
			$num_word = "{$fmt->format($entero)}" . (($arr[0]>=1000000 && $desc_moneda !== "") ? " de " : " ") . $desc_moneda;
			if (isset($decimos) && $decimos > 0) {
				$num_word .= " $sep  {$fmt->format($decimos)} $desc_decimal";
			}
		}
		return $num_word;
	}

    public static function isEmptyString($data) {
        return (trim($data) === "" or $data === null);
    }

    public static function isEmptyNumber($data) {
        return ($data === 0 or $data === null);
    }
}
?>
