<?php
class Person
{
    public $name;
    public $age;

    function display()
    {
        echo "Name: " . $this->name . "<br>";
        echo "Age: " . $this->age . "<br>";
    }
}

class Student extends Person
{
    public $roll;

    function showStudent()
    {
        $this->display();
        echo "Roll No: " . $this->roll . "<br>";
    }
}

class Teacher extends Person
{
    public $subject;

    function showTeacher()
    {
        $this->display();
        echo "Subject: " . $this->subject . "<br>";
    }
}

$s = new Student();
$s->name = "Ram";
$s->age = 20;
$s->roll = 1;

echo "Student Information:<br>";
$s->showStudent();

$t = new Teacher();
$t->name = "Hari";
$t->age = 35;
$t->subject = "PHP";

echo "<br>Teacher Information:<br>";
$t->showTeacher();
?>