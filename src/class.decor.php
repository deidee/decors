<?php

require_once 'function.dejade.php';

class Decor
{
    private $blocks = 1;
    private $cols = 1;
    private $height = 300;
    private $width = 300;
    private $rows = 1;
    private $size = 24;
    private $palette = [];
    private $style = 'blocks';
    private $styles = ['blocks', 'lines', 'blobs'];
    private $type = 'png';

    public function __construct($settings = []) {

        if(!empty($settings)):
            foreach($settings as $key => $value):
                $this->$key = $value;
            endforeach;
        endif;

        $this->cols = ceil($this->width / $this->size);
        $this->rows = ceil($this->height / $this->size);
        $this->blocks = $this->rows * $this->cols;

        // Fill the palette with colors.
        $this->populate();

        try {
            $this->im = new Imagick();
            $this->im->newImage($this->width, $this->height, new ImagickPixel('#ffffff'));
            $this->im->setImageFormat($this->type);
        }
        catch(Exception $e) {
            die('Error when creating image: ' . $e->getMessage());
        }

        $this->draw();
    }

    public function __toString() {
        header('Content-Type: ' . $this->im->getImageMimeType());

        return $this->im->getImageBlob();
    }

    public function deJade() {
        $r = mt_rand(0, 127);
        $g = mt_rand(127, 255);
        $b = mt_rand(0, 191);

        return "rgb($r, $g, $b)";
    }

    public function draw() {
        $draw = new ImagickDraw();
        $draw->setStrokeWidth(0);
        $i = 0;

        for($row = 0; $row < $this->rows; $row++) {
            for($col = 0; $col < $this->cols; $col++) {
                $x1 = $col * $this->size;
                $x2 = $x1 + $this->size + mt_rand(-1, 1);
                $y1 = $row * $this->size;
                $y2 = $y1 + $this->size + mt_rand(-1, 1);
                $color = $this->palette[$i];

                $draw->setFillColor(new ImagickPixel($color));
                $draw->setFillOpacity(.5);
                $draw->rectangle($x1, $y1, $x2, $y2);

                $i++;
            }
        }

        $this->im->drawImage($draw);
    }

    public function getBlockCount() {
        return $this->blocks;
    }

    public function populate() {
        for($i = 0; $i < $this->blocks; $i ++) {
            $this->palette[] = $this->deJade();
        }

        // Pink for October.
        if(idate('m') === 10) {
            $this->palette[0] = 'rgb(255, 68, 136)';

            shuffle($this->palette);
        }
    }

    public function save() {
        $dir = '../dist/images/';
        $filename = 'image-' . time() . '.' . $this->im->getImageFormat();
        $target = $dir . $filename;

        file_put_contents($target, $this->im->getImageBlob());
    }
}
