<?php
$arr = [40, 10, 30, 20, 50];

echo "Original Array: ";
print_r($arr);

echo "<br>Count = " . count($arr);

echo "<br>Search 30 = " . array_search(30, $arr);

sort($arr);
echo "<br>Ascending Order: ";
print_r($arr);

rsort($arr);
echo "<br>Descending Order: ";
print_r($arr);

echo "<br>Sum = " . array_sum($arr);

echo "<br>Maximum = " . max($arr);

echo "<br>Minimum = " . min($arr);

array_push($arr, 60);
echo "<br>After Adding 60: ";
print_r($arr);

array_pop($arr);
echo "<br>After Removing Last Element: ";
print_r($arr);
?>