<?php
$marks = [75, 80, 65, 90, 85, 70, 60, 95, 88, 77];

echo "Marks: ";
print_r($marks);

echo "<br><br>Total Marks = " . array_sum($marks);

echo "<br>Average Marks = " .
    (array_sum($marks) / count($marks));

echo "<br>Highest Marks = " . max($marks);

echo "<br>Lowest Marks = " . min($marks);

echo "<br>Number of Students = " . count($marks);

sort($marks);
echo "<br><br>Ascending Order: ";
print_r($marks);

rsort($marks);
echo "<br><br>Descending Order: ";
print_r($marks);
?>