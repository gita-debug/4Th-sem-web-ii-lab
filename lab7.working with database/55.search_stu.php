
<?php
$conn = mysqli_connect("localhost", "root", "Neu90@ane", "college_db1");

if (!$conn) {
    die("Connection failed");
}

$course = $_GET['course'] ?? '';
$status = $_GET['status'] ?? '';
$rollno = $_GET['rollno'] ?? '';

$sql = "SELECT students.*, courses.title
        FROM students
        JOIN courses
        ON students.course_id = courses.id
        WHERE 1=1";

if ($course != "") {
    $sql .= " AND students.course_id = '$course'";
}

if ($status != "") {
    $sql .= " AND students.status = '$status'";
}

if ($rollno != "") {
    $sql .= " AND students.rollno LIKE '%$rollno%'";
}

$result = mysqli_query($conn, $sql);
?>

<h2>Search Student Records</h2>

<form method="GET">

    Course:
    <select name="course">
        <option value="">All Courses</option>
        <option value="1">BIM</option>
        <option value="2">BCA</option>
        <option value="3">BIT</option>
    </select>

    Status:
    <select name="status">
        <option value="">All</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select>

    Roll Number:
    <input type="text" name="rollno">

    <button type="submit">Search</button>

</form>

<h2>Student Records</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Roll Number</th>
    <th>Status</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['rollno']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>

<?php
}
?>

</table>

<?php
mysqli_close($conn);
?>
