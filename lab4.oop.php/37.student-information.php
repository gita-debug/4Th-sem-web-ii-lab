<?php
class Student
{
    public $roll,
    $name,
    $course,
    $marks;

    function display()
    {
        echo "Roll No: " . $this->roll . "<br>";
        echo "Name: " . $this->name . "<br>";
        echo "Course: " . $this->course . "<br>";
        echo "Marks: " . $this->marks;
    }
}

$obj = new Student();

$obj->roll = 1;
$obj->name = "Ram";
$obj->course = "BIM";
$obj->marks = 85;

$obj->display();
?>