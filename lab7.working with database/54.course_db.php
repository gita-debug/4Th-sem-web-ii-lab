
<?php

// ADD COURSE
if (isset($_POST['add_course'])) {

    $title = $_POST['title'];
    $duration = $_POST['duration'];
    $status = $_POST['course_status'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO courses (title, duration, status)
         VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sss", $title, $duration, $status);
    mysqli_stmt_execute($stmt);

    echo "Course added successfully.";
}

// UPDATE COURSE
if (isset($_POST['update_course'])) {

    $id = $_POST['course_id'];
    $title = $_POST['title'];
    $duration = $_POST['duration'];
    $status = $_POST['course_status'];

    $stmt = mysqli_prepare($conn,
        "UPDATE courses SET title=?, duration=?, status=? WHERE id=?");

    mysqli_stmt_bind_param($stmt, "sssi", $title, $duration, $status, $id);
    mysqli_stmt_execute($stmt);

    echo "Course updated successfully.";
}

// DELETE COURSE
if (isset($_POST['delete_course'])) {

    $id = $_POST['course_id'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM courses WHERE id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "Course deleted successfully.";
    } else {
        echo "Cannot delete course. It may be linked with students.";
    }
}

// ADD STUDENT
if (isset($_POST['add_student'])) {

    $name = $_POST['name'];
    $course_id = $_POST['course_id'];
    $fee = $_POST['fee'];
    $rollno = $_POST['rollno'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $dob = $_POST['dob'];
    $status = $_POST['student_status'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO students
        (name, course_id, fee, rollno, phone, address, dob, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "sidsssss",
        $name, $course_id, $fee, $rollno,
        $phone, $address, $dob, $status
    );

    mysqli_stmt_execute($stmt);

    echo "Student added successfully.";
}

// UPDATE STUDENT
if (isset($_POST['update_student'])) {

    $id = $_POST['student_id'];
    $name = $_POST['name'];
    $course_id = $_POST['course_id'];
    $fee = $_POST['fee'];
    $rollno = $_POST['rollno'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $dob = $_POST['dob'];
    $status = $_POST['student_status'];

    $stmt = mysqli_prepare($conn,
        "UPDATE students SET name=?, course_id=?, fee=?,
        rollno=?, phone=?, address=?, dob=?, status=? WHERE id=?");

    mysqli_stmt_bind_param(
        $stmt, "sidsssssi",
        $name, $course_id, $fee, $rollno,
        $phone, $address, $dob, $status, $id
    );

    mysqli_stmt_execute($stmt);

    echo "Student updated successfully.";
}

// DELETE STUDENT
if (isset($_POST['delete_student'])) {

    $id = $_POST['student_id'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM students WHERE id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    echo "Student deleted successfully.";
}
?>

<h2>Course Management</h2>

<h3>Add Course</h3>

<form method="post">

    Course Title:
    <input type="text" name="title" required><br>

    Duration:
    <input type="text" name="duration" required><br>

    Status:
    <select name="course_status">
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select><br><br>

    <button type="submit" name="add_course">Add Course</button>

</form>

<hr>

<h3>Update Course</h3>
<form method="post">
    Course ID:
    <input type="number" name="course_id" required><br>
    Course Title:
    <input type="text" name="title" required><br>
    Duration:
    <input type="text" name="duration" required><br>
    Status:
    <select name="course_status">
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select><br>

    <button type="submit" name="update_course">Update Course</button>

</form>

<hr>

<h3>Delete Course</h3>

<form method="post">

    Course ID:
    <input type="number" name="course_id" required>

    <button type="submit" name="delete_course">Delete Course</button>

</form>

<hr>

<h2>Student Management</h2>
<h3>Add Student</h3>

<form method="post">

    Name:
    <input type="text" name="name" required><br>

    Course:
    <select name="course_id" required>
        <?php
        $courses = mysqli_query($conn, "SELECT * FROM courses");

        while ($c = mysqli_fetch_assoc($courses)) {
            echo "<option value='" . $c['id'] . "'>" .
            htmlspecialchars($c['title']) . "</option>";
        }
        ?>
    </select><br>

    Fee:
    <input type="number" step="0.01" name="fee" required><br>

    Roll Number:
    <input type="text" name="rollno" required><br>

    Phone:
    <input type="text" name="phone" required><br>

    Address:
    <input type="text" name="address" required><br>

    Date of Birth:
    <input type="date" name="dob" required><br>

    Status:
    <select name="student_status">
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select><br>

    <button type="submit" name="add_student">Add Student</button>

</form>

<hr>

<h3>Update Student</h3>

<form method="post">

    Student ID:
    <input type="number" name="student_id" required><br>

    Name:
    <input type="text" name="name" required><br>

    Course ID:
    <input type="number" name="course_id" required><br>

    Fee:
    <input type="number" step="0.01" name="fee" required><br>

    Roll Number:
    <input type="text" name="rollno" required><br>

    Phone:
    <input type="text" name="phone" required><br>

    Address:
    <input type="text" name="address" required><br>

    Date of Birth:
    <input type="date" name="dob" required><br>

    Status:
    <select name="student_status">
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select><br>

    <button type="submit" name="update_student">Update Student</button>

</form>

<hr>

<h3>Delete Student</h3>

<form method="post">

    Student ID:
    <input type="number" name="student_id" required>

    <button type="submit" name="delete_student">Delete Student</button>

</form>

<hr>

<h2>Course Records</h2>

<table border="1" cellpadding="8">

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Duration</th>
    <th>Status</th>
    <th>Created At</th>
    <th>Updated At</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM courses");

while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['title']); ?></td>
    <td><?php echo htmlspecialchars($row['duration']); ?></td>
    <td><?php echo $row['status']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
    <td><?php echo $row['updated_at']; ?></td>
</tr>

<?php
}
?>

</table>

<hr>

<h2>Student Records</h2>

<table border="1" cellpadding="8">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Fee</th>
    <th>Roll No</th>
    <th>Phone</th>
    <th>Address</th>
    <th>DOB</th>
    <th>Status</th>
    <th>Created At</th>
    <th>Updated At</th>
</tr>

<?php
$result = mysqli_query($conn,
    "SELECT students.*, courses.title
     FROM students
     LEFT JOIN courses ON students.course_id = courses.id");

while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['title'] ?? ''); ?></td>
    <td><?php echo $row['fee']; ?></td>
    <td><?php echo htmlspecialchars($row['rollno']); ?></td>
    <td><?php echo htmlspecialchars($row['phone']); ?></td>
    <td><?php echo htmlspecialchars($row['address']); ?></td>
    <td><?php echo $row['dob']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
    <td><?php echo $row['updated_at']; ?></td>
</tr>

<?php
}
?>

</table>
