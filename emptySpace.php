<?php
class Empty_Space {
    private $name = "Empty Space";
    private $width = 1;
    private $length = 1;
    private $height = 1;
    private $weight = 0;

    public function get_name() {
        return $this->name;
    }
    public function set_name($name) {
        $this->name = $name;
    }

}
?>
