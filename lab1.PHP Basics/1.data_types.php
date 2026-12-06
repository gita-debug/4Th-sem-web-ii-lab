
<?php
$name = "Gita";                 
$age = 21;                      
$height = 5.2;                  
$isStudent = true;              
$colors = array("Red", "Blue", "Green"); 
$value = null;                  

echo "Name: " . $name . "<br>";
print "Age: " . $age . "<br>";
echo "Height: " . $height . "<br>";
echo "Student: ";
var_dump($isStudent);

echo "<br>Array contents: ";
print_r($colors);

echo "<br><br>Array details: ";
var_dump($colors);

echo "<br>Name data type: ";
var_dump($name);

echo "<br>Age data type: ";
var_dump($age);

echo "<br>Height data type: ";
var_dump($height);

echo "<br>Null value: ";
var_dump($value);
?>