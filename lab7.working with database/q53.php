
<?php
$conn = mysqli_connect("localhost", "root", "Neu90@ane", "q53_college");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!is_dir("uploads")) {
    mkdir("uploads");
}

if (isset($_POST['save'])) {
    $name = trim($_POST['name']);
    $rank = $_POST['rank'];
    $status = $_POST['status'];
    $created_by = trim($_POST['created_by']);

    if ($name == "" || !is_numeric($rank) || $created_by == "") {
        echo "Please enter valid details.";
    } else {
        $image = "";

        if (!empty($_FILES['image']['name'])) {
            $image = time() . "_" . basename($_FILES['image']['name']);
            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                "uploads/" . $image
            );
        }

        $stmt = mysqli_prepare($conn,
            "INSERT INTO students
            (name, `rank`, status, image, created_by)
            VALUES (?, ?, ?, ?, ?)");

        mysqli_stmt_bind_param(
            $stmt, "sisss",
            $name, $rank, $status, $image, $created_by
        );

        mysqli_stmt_execute($stmt);
        echo "Student record saved successfully.";
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $rank = $_POST['rank'];
    $status = $_POST['status'];
    $updated_by = trim($_POST['updated_by']);

    if ($name == "" || !is_numeric($rank) || $updated_by == "") {
        echo "Please enter valid details.";
    } else {
        $stmt = mysqli_prepare($conn,
            "UPDATE students SET name=?, `rank`=?,
            status=?, updated_by=? WHERE id=?");

        mysqli_stmt_bind_param(
            $stmt, "sissi",
            $name, $rank, $status, $updated_by, $id
        );

        mysqli_stmt_execute($stmt);
        echo "Student record updated successfully.";
    }
}

if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM students WHERE id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    echo "Student record deleted successfully.";
}

$result = mysqli_query($conn, "SELECT * FROM students");
?>

<h3>Add Student</h3>

<form method="post" enctype="multipart/form-data">
    Name: <input type="text" name="name" required><br>
    Rank: <input type="number" name="rank" required><br>

    Status:
    <select name="status">
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select><br>

    Image: <input type="file" name="image"><br>
    Created By: <input type="text" name="created_by" required><br>

    <button type="submit" name="save">Save</button>
</form>

<hr>

<h3>Update Student</h3>

<form method="post">
    Student ID: <input type="number" name="id" required><br>
    Name: <input type="text" name="name" required><br>
    Rank: <input type="number" name="rank" required><br>

    Status:
    <select name="status">
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
    </select><br><br>

    Updated By: <input type="text" name="updated_by" required><br>

    <button type="submit" name="update">Update</button>
</form>

<hr>

<h3>Delete Student</h3>

<form method="post">
    Student ID: <input type="number" name="id" required>
    <button type="submit" name="delete">Delete</button>
</form>

<hr>

<h3>Student Records</h3>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Rank</th>
    <th>Status</th>
    <th>Image</th>
    <th>Created By</th>
    <th>Updated By</th>
    <th>Created At</th>
    <th>Updated At</th>
</tr>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo $row['rank']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <?php
        if ($row['image'] != "") {
            echo "<img src='uploads/" .
            htmlspecialchars($row['image']) .
            "' width='60'>";
        }
        ?>
    </td>
    <td><?php echo htmlspecialchars($row['created_by']); ?></td>
    <td><?php echo htmlspecialchars($row['updated_by']); ?></td>
    <td><?php echo $row['created_at']; ?></td>
    <td><?php echo $row['updated_at']; ?></td>
</tr>
<?php } ?>
</table>