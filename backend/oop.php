<?php

// oop in php

// class is a blueprint of an object
class Car {
    // properties
    public $color;
    public $model;

    // constructor
    public function __construct($color, $model) {
        $this->color = $color;
        $this->model = $model;
    }

    // method
    public function message() {
        return "My car is a " . $this->color . " " . $this->model . ".";
    }
}

?>