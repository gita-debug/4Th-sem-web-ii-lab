<?php
$students = array(
    "Ram", "Sita", "Hari", "Gita", "Mohan",
    "Rita", "Krishna", "Nita", "Suman", "Rohan"
);

echo "Original Array: ";
print_r($students);

// Extract selected students
$slice = array_slice($students, 2, 3);
echo "<br><br>Selected Students: ";
print_r($slice);

// Remove selected students
$remove = $students;
array_splice($remove, 2, 2);
echo "<br><br>After Removing Students: ";
print_r($remove);

// Replace selected students
$replace = $students;
array_splice($replace, 2, 2, array("Amit", "Anita"));
echo "<br><br>After Replacing Students: ";
print_r($replace);
?>