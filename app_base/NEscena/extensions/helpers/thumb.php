<?php
class thumb {

	static $image;
	static $type;
	static $width;
	static $height;

	public static function CreaThumbanail($path, $maxWidth) {
		//$imagen = FILE_PATH . $path;
		//$info = pathinfo($path);
		//$nombre = $info['dirname'] . "/thumb-" . $info['basename'];
		if (file_exists($path)) {
			if (self::loadImage($path)) {
				if (self::$width > $maxWidth) {
					self::resize($maxWidth, 'width');
				}
				//if (self::width > self::height) {
				//	self::resize($maxWidth, 'width');
				//} else {
				//	self::resize($maxWidth/2, 'width');
				//}
				//self::save($nombre);
			}
		}
		//self::loadImage($nombre);
		//self::show();
		ob_start();
		imagejpeg(self::$image);
		$contents = ob_get_contents();
		ob_end_clean();
		return "data:image/jpeg;base64,".base64_encode($contents); //$nombre;
	}

	//---M�todo de leer la imagen
	public static function loadImage($name) {
		//---Tomar las dimensiones de la imagen
		if (file_exists($name)) {
			$info = getimagesize($name);

			self::$width = $info[0];
			self::$height = $info[1];
			self::$type = $info[2];

			//---Dependiendo del tipo de imagen crear una nueva imagen
			switch(self::$type){
				case IMAGETYPE_JPEG:
					self::$image = imagecreatefromjpeg($name);
					break;
				case IMAGETYPE_GIF:
					self::$image = imagecreatefromgif($name);
					break;
				case IMAGETYPE_PNG:
					self::$image = imagecreatefrompng($name);
					break;
			}
			return true;
		} else {
			return false;
		}
	}

	//---M�todo de guardar la imagen
	public static function save($name, $quality = 100) {
		//---Guardar la imagen en el tipo de archivo correcto
		switch(self::$type){
			case IMAGETYPE_JPEG:
				imagejpeg(self::$image, $name, $quality);
				break;
			case IMAGETYPE_GIF:
				imagegif(self::$image, $name);
				break;
			case IMAGETYPE_PNG:
				$pngquality = floor(($quality - 10) / 10);
				imagepng(self::$image, $name, $pngquality);
				break;
		}
		imagedestroy(self::$image);
	}

	//---M�todo de mostrar la imagen sin salvarla
	public static function show() {
		//---Mostrar la imagen dependiendo del tipo de archivo
		//switch(self::type){
		//	case IMAGETYPE_JPEG:
		//		imagejpeg(self::image);
		//		break;
		//	case IMAGETYPE_GIF:
		//		imagegif(self::image);
		//		break;
		//	case IMAGETYPE_PNG:
		//		imagepng(self::image);
		//		break;
		//}
		//header("Content-type: image/jpeg");
		imagejpeg(self::$image, null, 80);

	}

	//---M�todo de redimensionar la imagen sin deformarla
	public static function resize($value, $prop){
		//---Determinar la propiedad a redimensionar y la propiedad opuesta
		$prop_value = ($prop == 'width') ? self::$width : self::$height;
		$prop_versus = ($prop == 'width') ? self::$height : self::$width;

		//---Determinar el valor opuesto a la propiedad a redimensionar
		$pcent = $value / $prop_value;
		$value_versus = $prop_versus * $pcent;

		//---Crear la imagen dependiendo de la propiedad a variar
		$image = ($prop == 'width') ? imagecreatetruecolor($value, $value_versus) : imagecreatetruecolor($value_versus, $value);

		//---Hacer una copia de la imagen dependiendo de la propiedad a variar
		switch($prop){
			case 'width':
				imagecopyresampled($image, self::$image, 0, 0, 0, 0, $value, $value_versus, self::$width, self::$height);
				break;
			case 'height':
				imagecopyresampled($image, self::$image, 0, 0, 0, 0, $value_versus, $value, self::$width, self::$height);
				break;
		}

		//---Actualizar la imagen y sus dimensiones
		self::$width = imagesx($image);
		self::$height = imagesy($image);
		self::$image = $image;
	}

	//---M�todo de extraer una secci�n de la imagen sin deformarla
	public static function crop($cwidth, $cheight, $pos = 'center') {
		//---Dependiendo del tama�o deseado redimensionar primero la imagen a uno de los valores
		if($cwidth > $cheight){
			self::resize($cwidth, 'width');
		}else{
			self::resize($cheight, 'height');
		}

		//---Crear la imagen tomando la porci�n del centro de la imagen redimensionada con las dimensiones deseadas
		$image = imagecreatetruecolor($cwidth, $cheight);

		switch($pos){
			case 'center':
				imagecopyresampled($image, self::$image, 0, 0, abs((self::$width - $cwidth) / 2), abs((self::$height - $cheight) / 2), $cwidth, $cheight, $cwidth, $cheight);
				break;
			case 'left':
				imagecopyresampled($image, self::$image, 0, 0, 0, abs((self::$height - $cheight) / 2), $cwidth, $cheight, $cwidth, $cheight);
				break;
			case 'right':
				imagecopyresampled($image, self::$image, 0, 0, self::$width - $cwidth, abs((self::$height - $cheight) / 2), $cwidth, $cheight, $cwidth, $cheight);
				break;
			case 'top':
				imagecopyresampled($image, self::$image, 0, 0, abs((self::$width - $cwidth) / 2), 0, $cwidth, $cheight, $cwidth, $cheight);
				break;
			case 'bottom':
				imagecopyresampled($image, self::$image, 0, 0, abs((self::$width - $cwidth) / 2), self::$height - $cheight, $cwidth, $cheight, $cwidth, $cheight);
				break;
		}

		self::$image = $image;
	}
}
?>
