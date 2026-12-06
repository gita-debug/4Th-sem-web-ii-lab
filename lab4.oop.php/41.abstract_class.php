<?php
abstract class Shape
{
    abstract public function area();
}

interface Color
{
    public function displayColor();
}

class Rectangle extends Shape implements Color
{
    public $length = 10;
    public $breadth = 5;

    public function area()
    {
        return $this->length * $this->breadth;
    }

    public function displayColor()
    {
        echo "Color: Blue<br>";
    }
}

$obj = new Rectangle();

echo "Area = " . $obj->area() . "<br>";
$obj->displayColor();
?>