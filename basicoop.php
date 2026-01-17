<?php
// Define a class
class Car {
    // Properties
    public $brand;
    public $color;

    // Constructor
    public function __construct($brand, $color) {
        $this->brand = $brand;
        $this->color = $color;
    }

    // function
    public function drive() {
        echo "The {$this->color} {$this->brand} is driving.<br>";
    }
}

// Create objects
$car1 = new Car("Toyota", "Red");
$car2 = new Car("BMW", "Blue");

// Use methods/functions
$car1->drive();
$car2->drive();
?>