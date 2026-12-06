<?php
$marks = array(
    "Ram" => 75,
    "Sita" => 90,
    "Hari" => 65,
    "Gita" => 85
);

echo "Student Names: ";
print_r(array_keys($marks));

echo "<br><br>Student Marks: ";
print_r(array_values($marks));

echo "<br><br>Search Sita: ";
if (array_key_exists("Sita", $marks))
{
    echo $marks["Sita"];
}
else
{
    echo "Student Not Found";
}

$nameAsc = $marks;
ksort($nameAsc);
echo "<br><br>Name Ascending: ";
print_r($nameAsc);

$nameDesc = $marks;
krsort($nameDesc);
echo "<br><br>Name Descending: ";
print_r($nameDesc);

$markAsc = $marks;
asort($markAsc);
echo "<br><br>Marks Ascending: ";
print_r($markAsc);

$markDesc = $marks;
arsort($markDesc);
echo "<br><br>Marks Descending: ";
print_r($markDesc);
?>