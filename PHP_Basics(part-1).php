<?php
// Shape.php
abstract class Shape {
    // Force child classes to implement area()
    abstract public function area(): float;
}

// Circle.php
class Circle extends Shape {
    protected float $radius;

    public function __construct(float $radius) {
        if ($radius < 0) throw new InvalidArgumentException("Radius must be non-negative");
        $this->radius = $radius;
    }

    public function area(): float {
        return pi() * ($this->radius ** 2);
    }
}

// Rectangle.php
class Rectangle extends Shape {
    protected float $width;
    protected float $height;

    public function __construct(float $width, float $height) {
        if ($width < 0 || $height < 0) throw new InvalidArgumentException("Width and height must be non-negative");
        $this->width = $width;
        $this->height = $height;
    }

    public function area(): float {
        return $this->width * $this->height;
    }
}

// demo.php
require_once 'Shape.php';
require_once 'Circle.php';
require_once 'Rectangle.php';

$shapes = [
    new Circle(3.5),
    new Rectangle(4, 6),
];

foreach ($shapes as $shape) {
    echo get_class($shape) . " area: " . $shape->area() . "\n";
}