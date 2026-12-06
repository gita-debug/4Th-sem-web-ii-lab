<?php
$student = [
    "name" => "Ram",
    "roll" => 1,
    "marks" => [
        "English" => 75,
        "Math" => 80,
        "Computer" => 85
    ]
];

$total = array_sum($student["marks"]);
$percentage = $total / count($student["marks"]);

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Name</th><td>" . $student["name"] . "</td></tr>";
echo "<tr><th>Roll No</th><td>" . $student["roll"] . "</td></tr>";
echo "</table>";

echo "<br>";

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Subject</th><th>Marks</th></tr>";

foreach ($student["marks"] as $subject => $mark)
{
    echo "<tr>";
    echo "<td>" . $subject . "</td>";
    echo "<td>" . $mark . "</td>";
    echo "</tr>";
}

echo "<tr><th>Total</th><th>" . $total . "</th></tr>";
echo "<tr><th>Percentage</th><th>" . $percentage . "%</th></tr>";
echo "</table>";
?>