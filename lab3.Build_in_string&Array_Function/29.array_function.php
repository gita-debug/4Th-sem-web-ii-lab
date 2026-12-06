<?php
$students = [
    "Ram", "Sita", "Hari", "Gita", "Shyam",
    "Rita", "Mina", "Asha", "Bikash", "Sita"
];

echo "Original Array: ";
print_r($students);

echo "<br><br>Count = " . count($students);

echo "<br>Search Sita = ";
echo (array_search("Sita", $students) !== false
    ? array_search("Sita", $students) : "Not found");

sort($students);
echo "<br><br>Ascending: ";
print_r($students);

rsort($students);
echo "<br><br>Descending: ";
print_r($students);

$reverse = array_reverse($students);
echo "<br><br>Reversed: ";
print_r($reverse);

array_push($students, "Anil", "Sunita");
echo "<br><br>After Adding: ";
print_r($students);

array_pop($students);
echo "<br><br>After Removing Last: ";
print_r($students);

$unique = array_unique($students);
echo "<br><br>After Removing Duplicates: ";
print_r($unique);
?>