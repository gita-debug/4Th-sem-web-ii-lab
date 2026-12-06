<?php
$students = array(
    array("roll" => 1, "name" => "ram", "course" => "BIM", "marks" => 75),
    array("roll" => 5, "name" => "rita", "course" => "BBA", "marks" => 80)
);

// Format student names
foreach ($students as $key => $student)
{
    $students[$key]["name"] =
        ucwords(strtolower($student["name"]));
}

// Search student by roll number
$search = 3;
echo "Search Result:<br>";

foreach ($students as $student)
{
    if ($student["roll"] == $search)
    {
        echo "Name = " . $student["name"] . "<br>";
        echo "Course = " . $student["course"] . "<br>";
    }
}

// Calculate average marks
$total = array_sum(array_column($students, "marks"));
$average = $total / count($students);

// Sort records by marks
$sorted = $students;
$marks = array_column($sorted, "marks");
array_multisort($marks, SORT_ASC, $sorted);

// Display sorted records
echo "<br>Student Records:<br>";

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>Roll</th>
        <th>Name</th>
        <th>Course</th>
        <th>Marks</th>
      </tr>";

foreach ($sorted as $student)
{
    echo "<tr>";
    echo "<td>" . $student["roll"] . "</td>";
    echo "<td>" . $student["name"] . "</td>";
    echo "<td>" . $student["course"] . "</td>";
    echo "<td>" . $student["marks"] . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<br>Total Marks = " . $total;
echo "<br>Average Marks = " . $average;
?>