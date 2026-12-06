<?php
class Student
{
    public static $college = "Shanker Dev Campus";

    public static function display()
    {
        echo "College Name: " . self::$college;
    }
}

Student::display();
?>