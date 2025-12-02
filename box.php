<?php class Box {
    // Box attributes
    protected $width;
    protected $length;
    protected $height;
    protected $weight;
    protected $name;
    protected $coordinates;
    protected $orientation;
  
    public function __construct($height, $width, $length, $weight = 0, $name = "") {
	    $dimensions = [$height,$width,$length];
        if (get_class($this) == "Box") {
	        sort($dimensions); //To allow boxes to take prefer planar space rather than height
        }
        $this->name = $name;
        $this->height = $dimensions[0];
        $this->width = $dimensions[1];
        $this->length = $dimensions[2];
        $this->weight = $weight;
    }

    // Box setters
    public function set_name($name) {
        $this->name = $name;
    }
    public function set_width($width) {
      $this->width = $width;
    }
    public function set_length($length) {
        $this->length = $length;
    }
    public function set_height($height) {
        $this->height = $height;
    }
    public function set_weight($weight) {
        $this->weight = $weight;
    }
    public function set_coordinates($coordinates) {
        $this->coordinates = $coordinates;
    }
    public function set_orientation($orientation) {
        $this->orientation = $orientation;
    }

    //Box getters
    public function get_name() {
        return $this->name;
    }
    public function get_width() {
        return $this->width;
    }
    public function get_length() {
        return $this->length;
    }
    public function get_height() {
        return $this->height;
    }
    public function get_weight() {
        return $this->weight;
    }
    public function get_coordinates() {
        return $this->coordinates;
    }
    public function get_orientation() {
        return $this->orientation;
    }

    //Box methods
    public function get_volume() {
        return $this->width * $this->height * $this->length;
    }
    public function get_density() {
        return $this->weight/$this->get_volume();
    }
    public function rotate_box($box, $rotation_index) {
        $box_dimensions = [$box->get_height(),$box->get_width(),$box->get_length()];
        sort($box_dimensions);
        $height = [0,0,1,1,2,2];
        $width = [2,1,0,2,0,1];
        $length = [1,2,2,0,1,0];
        $box->set_height($box_dimensions[$height[$rotation_index]]);
        $box->set_width($box_dimensions[$width[$rotation_index]]);
        $box->set_length($box_dimensions[$length[$rotation_index]]);
    }
  }  
?>

