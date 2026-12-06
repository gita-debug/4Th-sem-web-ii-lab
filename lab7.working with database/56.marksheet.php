
<?php

$conn = mysqli_connect("localhost", "root", "Neu90@ane", "college_db1");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT students.name, students.rollno,
        student_marks.*
        FROM students
        JOIN student_marks
        ON students.id = student_marks.student_id
        WHERE student_marks.student_id = 1";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

if ($row) {

    $marks = [
        $row['english'],
        $row['account'],
        $row['economics'],
        $row['computer'],
        $row['statistics']
    ];

    $total = array_sum($marks);

    $percentage = ($total / 500) * 100;

    if ($percentage >= 80) {
        $grade = "A";
    }
    elseif ($percentage >= 70) {
        $grade = "B";
    }
    elseif ($percentage >= 60) {
        $grade = "C";
    }
    elseif ($percentage >= 40) {
        $grade = "D";
    }
    else {
        $grade = "Fail";
    }

?>

<h2 align="left">Student Mark Sheet</h2>

<table border="1" cellpadding="10" align="left">

<tr>
    <th>Name</th>
    <td><?php echo $row['name']; ?></td>
</tr>

<tr>
    <th>Roll Number</th>
    <td><?php echo $row['rollno']; ?></td>
</tr>

<tr>
    <th>English</th>
    <td><?php echo $row['english']; ?></td>
</tr>

<tr>
    <th>Account</th>
    <td><?php echo $row['account']; ?></td>
</tr>

<tr>
    <th>Economics</th>
    <td><?php echo $row['economics']; ?></td>
</tr>

<tr>
    <th>Computer</th>
    <td><?php echo $row['computer']; ?></td>
</tr>

<tr>
    <th>Statistics</th>
    <td><?php echo $row['statistics']; ?></td>
</tr>

<tr>
    <th>Total Marks</th>
    <td><?php echo $total; ?>/500</td>
</tr>

<tr>
    <th>Percentage</th>
    <td><?php echo number_format($percentage, 2); ?>%</td>
</tr>

<tr>
    <th>Grade</th>
    <td><?php echo $grade; ?></td>
</tr>

</table>

<?php
}
else {
    echo "Student record not found.";
}

mysqli_close($conn);

?>
