<?php
class Car
{
    function __construct()
    {
        echo "Car object created.<br>";
    }

    function display()
    {
        echo "This is a car.<br>";
    }

    function __destruct()
    {
        echo "Car object destroyed.";
    }
}

$obj = new Car();
$obj->display();
?>