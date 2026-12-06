<?php
$file = "students.csv";
// Add student record
if (isset($_POST['add'])) {
    $fp = fopen($file, "a");
    $data = [
        $_POST['roll'],
        $_POST['name'],
        $_POST['course'],
        $_POST['marks']
    ];
    fputcsv($fp, $data);
    fclose($fp);
    echo "Record added successfully.<br>";
}
// Display student records
if (isset($_POST['display'])) {
    if (file_exists($file)) {
        $fp = fopen($file, "r");
        echo "<h3>Student Records</h3>";
        while (($data = fgetcsv($fp)) !== false) {
            echo "Roll: ".$data[0]." ";
            echo "Name: ".$data[1]." ";
            echo "Course: ".$data[2]." ";
            echo "Marks: ".$data[3]."<br>";
        }
        fclose($fp);
    } else {
        echo "No records found.<br>";
    }}
// Search student record
if (isset($_POST['search'])) {
    $found = false;
    if (file_exists($file)) {
        $fp = fopen($file, "r");
        while (($data = fgetcsv($fp)) !== false) {
            if ($data[0] == $_POST['roll']) {
                echo "Record Found: ".$data[1]." - ".$data[2]." - ".$data[3]."<br>";
                $found = true;
                break;
            }
        }

        fclose($fp);
    }
    if (!$found) {
        echo "Record not found.<br>";
    }}
// Update student record
if (isset($_POST['update'])) {
    $records = [];
    $found = false;
    if (file_exists($file)) {
        $fp = fopen($file, "r");

        while (($data = fgetcsv($fp)) !== false) {
            if ($data[0] == $_POST['roll']) {
                $data[1] = $_POST['name'];
                $data[2] = $_POST['course'];
                $data[3] = $_POST['marks'];
                $found = true;
            }

            $records[] = $data;
        }

        fclose($fp);
    }

    if ($found) {
        $fp = fopen($file, "w");

        foreach ($records as $data) {
            fputcsv($fp, $data);
        }

        fclose($fp);
        echo "Record updated successfully.<br>";
    } else {
        echo "Record not found.<br>";
    }
}
// Delete student record
if (isset($_POST['delete'])) {
    $records = [];
    $found = false;
    if (file_exists($file)) {
        $fp = fopen($file, "r");
        while (($data = fgetcsv($fp)) !== false) {
            if ($data[0] == $_POST['roll']) {
                $found = true;
                continue;
            }
            $records[] = $data;
        }
        fclose($fp);}
    if ($found) {
        $fp = fopen($file, "w");

        foreach ($records as $data) {
            fputcsv($fp, $data);
        }
        fclose($fp);
        echo "Record deleted successfully.<br>";
    } else {
        echo "Record not found.<br>";
    }}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Student Record System</h2>
<form method="post">
    Roll Number:
    <input type="number" name="roll" required><br><br>
    Name:
    <input type="text" name="name"><br><br>
    Course:
    <input type="text" name="course"><br><br>
    Marks:
    <input type="number" name="marks"><br><br>
    <input type="submit" name="add" value="Add Record">
    <input type="submit" name="display" value="Display Records">
    <input type="submit" name="search" value="Search Record">
    <input type="submit" name="update" value="Update Record">
    <input type="submit" name="delete" value="Delete Record">
</form>
</body>
</html>