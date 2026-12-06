<?php
$classA = array("Ram", "Sita", "Hari", "Gita");
$classB = array("Sita", "Gita", "Mohan", "Rita");

$merge = array_merge($classA, $classB);
$common = array_intersect($classA, $classB);
$onlyA = array_diff($classA, $classB);

echo "Class A: ";
print_r($classA);

echo "<br><br>Class B: ";
print_r($classB);

echo "<br><br>Merged Array: ";
print_r($merge);

echo "<br><br>Common Students: ";
print_r($common);

echo "<br><br>Students Only in Class A: ";
print_r($onlyA);
?>