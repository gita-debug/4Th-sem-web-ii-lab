<?php
class Student
{
    public $name = "prabesh";
    private $marks = 85;
    protected $course = "BCA";

    public function display()
    {
        echo "Name: " . $this->name . "<br>";
        echo "Marks: " . $this->marks . "<br>";
        echo "Course: " . $this->course;
    }
}

$obj = new Student();
$obj->display();
?>