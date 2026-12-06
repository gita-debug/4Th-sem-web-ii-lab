<?php
namespace College;

class Student
{
    function display()
    {
        echo "This is College Student class.<br>";
    }
}

namespace School;

class Student
{
    function display()
    {
        echo "This is School Student class.<br>";
    }
}

$student1 = new \College\Student();
$student2 = new \School\Student();

$student1->display();
$student2->display();
?>