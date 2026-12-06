
<?php
$conn = mysqli_connect("localhost", "root", "Neu90@ane", "college");

if ($conn) {
    echo "Database connected successfully.";
} else {
    echo "Connection failed: " . mysqli_connect_error();
}
?>
