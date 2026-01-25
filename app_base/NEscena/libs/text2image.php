<?php

/**
 * TextToImage class
 * This class converts text to image
 *
 * @author    CodexWorld Dev Team
 * @link    http://www.codexworld.com
 * @license    http://www.codexworld.com/license/
 */
class Text2Image {
    /**
     * Create image from text
     * @param string text to convert into image
     * @param int font size of text
     * @param int width of the image
     * @param int height of the image
     */
    static function createImage($text, $fontSize = 20, $imgWidth = 400, $imgHeight = 500, $angle = 0){

        //text font path
        $font = FILE_PATH . 'fonts/the_unseen.ttf';

        //create the image
        $img = imagecreatetruecolor($imgWidth, $imgHeight);

        //create some colors
        $white = imagecolorallocate($img, 255, 255, 255);
        $grey = imagecolorallocate($img, 128, 128, 128);
        $black = imagecolorallocate($img, 0, 0, 0);
        imagefilledrectangle($img, 1, 1, $imgWidth - 2, $imgHeight - 2, $white);

        //break lines
        $splitText = explode ( "|" , $text );
        $lines = count($splitText);

        foreach($splitText as $txt){
            $textBox = imagettfbbox($fontSize,$angle,$font,$txt);
            $textWidth = abs(max($textBox[2], $textBox[4]));
            $textHeight = abs(max($textBox[5], $textBox[7]));
            $x = (imagesx($img) - $textWidth)/2;
            $y = ((imagesy($img) + $textHeight)/2)-($lines-2)*$textHeight;
            $lines = $lines-1;

            //add some shadow to the text
            imagettftext($img, $fontSize, $angle, $x, $y, $grey, $font, $txt);

            //add the text
            imagettftext($img, $fontSize, $angle, $x, $y, $black, $font, $txt);
        }
        return $img;
    }

    /**
     * Display image
     */
    static function showImage($img){
        header("Content-type: image/jpeg");
        imagejpeg($img, null, 80);
    }

    /**
     * Save image as png format
     * @param string file name to save
     * @param string location to save image file
     */
    static function saveAsPng($img, $fileName = 'text-image', $location = ''){
        $fileName = $fileName.".png";
        $fileName = !empty($location)?$location.$fileName:$fileName;
        return imagepng($img, $fileName);
    }

    /**
     * Save image as jpg format
     * @param string file name to save
     * @param string location to save image file
     */
    static function saveAsJpg($img, $fileName = 'text-image', $location = ''){
        $fileName = $fileName.".jpg";
        $fileName = !empty($location)?$location.$fileName:$fileName;
        return imagejpeg($img, $fileName);
    }
}
