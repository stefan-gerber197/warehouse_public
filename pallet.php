<?php 
include("box.php");
include("emptySpace.php");
class Pallet extends Box{

//Box attributes
private $boxes = array();
private $box_stack;
private $unstackable_boxes = array();
private $boxes_too_big_for_pallet = array();

public function get_boxes() {
    return $this->boxes;
}
public function __construct($height, $width, $length) {
    parent::__construct($height, $width, $length, 0, "Pallet");
    $this->initialize_stack();
    
}
private function initialize_stack() {
    $stack = array();
    for ($i = 0; $i < $this->get_height(); $i++)  {
        $plane = array();
        for ($j = 0; $j < $this->get_width(); $j++) {
            array_push($plane,array());
            for ($k = 0; $k < $this->get_length(); $k++) {
                $empty_space = new Empty_Space();
                $empty_space->set_name("(".$i.",".$j.",".$k.")");

                array_push($plane[$j],$empty_space);
            }
        }
        array_push($stack,$plane);
    }
    $this->box_stack = $stack;
}

private static function compare_volumes($a, $b)
{
    if ($a->get_volume() == $b->get_volume()) {
        return 0;
    }
    return ($a->get_volume() > $b->get_volume())?-1:1;
}
public function print_instructions() {
    foreach($this->boxes as $box) {
        if (!in_array($box,$this->unstackable_boxes)) {
            $coordinates = $box->get_coordinates();
            echo "<p>Place ".$box->get_name()." at [".$coordinates[0][0].",".$coordinates[0][1].",".$coordinates[0][2]."] in orientation #".$box->get_orientation()."</p>";
        }
    }

}
private function stack_boxes() {
    $this->initialize_stack();
    foreach ($this->boxes as $box) {
        if ($box->get_length() <= $this->height && $box->get_width() <= $this->width && $box->get_height() <= $this->length) {
            $this->insert_box_brute_force($box);
        } else {
            array_push($this -> boxes_too_big_for_pallet,$box);
        }
    }
}
public function add_box($box) {
    if (!in_array($box,$this->boxes)) {
        array_push($this->boxes,$box);
        usort($this->boxes, ['Pallet','compare_volumes']);
        $this->set_weight($this->get_weight() + $box->get_weight());
        $this->stack_boxes();
    }
}
public function get_box_stack() {
    return $this->box_stack;
}
public function get_unstackable_boxes() {
    return $this->unstackable_boxes;
}
private function add_unstackable_box($box) {
    if (!in_array($box,$this->unstackable_boxes)) {
        array_push($this->unstackable_boxes,$box);
    }
}
public function is_space_available($x, $y, $z, $box) {
    if ($x + $box->get_height() > $this->get_height() || $y + $box->get_width() > $this->get_width() || $z + $box->get_length() > $this->get_length()) {
        return false;
    }
    $temp_coordinates = array();
    $first_coordinate = array();
    $temp_box_stack = $this->box_stack;
    for ($i = $x; $i < $x + $box->get_height(); $i++) {
        for ($j = $y; $j < $y + $box->get_width(); $j++) {
            for ($k = $z; $k < $z + $box->get_length(); $k++) {
                if (is_a($this->box_stack[$i][$j][$k], 'Box')) {
                    return false;
                } else {
                    if ($first_coordinate == []) {
                        $first_coordinate = [$i,$j,$k];
                    }
                    $temp_box_stack[$i][$j][$k] = $box;

                }
            }
        }
    }
    $this->box_stack = $temp_box_stack;
    $box->set_coordinates($first_coordinate);
    return true;
}
public function remove_box($box) {
    for ($i = 0; $i < count($this->boxes); $i++) {
        if (($this->boxes)[$i] == $box) {
            unset(($this->boxes)[$i]);
            $this->boxes = array_values($this->boxes);
            $this->set_weight($this->get_weight() - $box->get_weight());
            $this->stack_boxes();
        }
    }
}
public function get_stack_data() {
    $stacked_boxes = array();
    foreach ($this->boxes as $box) {
        if (!in_array($box,$this->unstackable_boxes)) {
            if (isset($box->coordinates[2])) {
            array_push($stacked_boxes, ["length"=>$box->get_length(),"width"=>$box->get_height(),"height"=>$box->get_width(),"color" => "#".substr(bin2hex($box->get_name()),0, 6),"name" => htmlentities($box->get_name()), "coordinates" => [$box->coordinates[2] + $box->length/2 - $this->height/2,$box->coordinates[0] + $box->height/2 ,$box->coordinates[1] + $box->width/2- $this->width/2]]);
            }
        }
    }
    
    return ($stacked_boxes);

}
public function print_stack() {
    $style_buffer =  '<style>
    .row div {
    width:100px;
    height:100px;
     display:flex;
        align-items:center;
        justify-content:center;
        
}
        .row div.box {
    border:2px solid black;color:white;
    
        
}
        .row {
        display:flex;
        align-items:center;
        justify-content:center;
        flex-direction:column-reverse;
        
}
    .slice {
        display:flex;
        align-items:center;
        justify-content:center;
        flex-wrap:wrap;
        margin:20px;
        border:2px solid black;
        
    }

        .stack {
         display:flex;
        align-items:center;
        justify-content:center;
        flex-direction:column-reverse;
        gap:20px;
}
    </style>';
    $slices = array();
    $buffer = "";
    for ($i = 0; $i < $this->get_height(); $i++) {
        $plane = "";
        $isEmpty = true;
        for ($j = 0; $j < $this->get_width(); $j++) {
            $row = "";
            for ($k = 0; $k < $this->get_length(); $k++) {
                $box_class = "";
                if ((is_a($this->box_stack[$i][$j][$k],"Box"))) {
                    $isEmpty = false;
                    $box_class = "class = 'box' style = 'background:#".substr(bin2hex($this->box_stack[$i][$j][$k]->get_name()),0, 6).";'";
                }
                $row .= "<div ".$box_class.">".$this->box_stack[$i][$j][$k]->get_name()."</div>";

            }
            $plane .= "<div class = 'row'>".$row."</div>";
        }
        if (!$isEmpty) {
            $buffer .= "<div class = 'slice'>".$plane."</div>";
            array_push($slices,$plane);
        } else {
            break;
        }
    }
    return $style_buffer."<div class = 'stack'>".$buffer."</div>";
}

public function insert_box_brute_force($box) {
    for ($i = 0; $i < $this->get_height(); $i++) {
        for ($j = 0; $j < $this->get_length(); $j++) {
            for ($k = 0; $k < $this->get_width(); $k++) {
                $temp_box = $box;

                for ($rotation_index = 0; $rotation_index < 6; $rotation_index++) {
                    
                    $this->rotate_box($box, $rotation_index);
                    if ($this->is_space_available($i,$k,$j,$box)) {
                        $box->set_orientation($rotation_index);
                        return true;
                    } 
                }
                $box = $temp_box;
                
                
            }
        }
    } $this->add_unstackable_box($box);
    return false;
}

public function add_boxes($boxes) {
    $this->boxes = array_merge($this->boxes,$boxes);
    usort($this->boxes, ['Pallet','compare_volumes']);
    $this->stack_boxes();

}

}  
/*
$pallet = new Pallet(3,3,3);
$box1 = new Box(3,2,1,1,"Box1");

$box2 = new Box(3,2,1,1,"Box2");
$box3 = new Box(1,1,1,1,"Box3");
$box4 = new Box(1,1,1,1,"Box4");


$pallet->add_boxes([$box1,$box2,$box4]);

$pallet->print_stack();
$pallet->print_instructions();*/
?>


