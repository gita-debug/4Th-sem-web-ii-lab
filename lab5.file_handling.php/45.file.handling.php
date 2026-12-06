<?php
$file = "student.txt";
$newfile = "record.txt";
// Check whether file exists
if (file_exists($file)) {
    echo "File already exists.<br>";
} else {
    echo "File does not exist.<br>";
}
// Open and write data
$fp = fopen($file, "w");
if ($fp) {
    fwrite($fp, "Name: Ram<br>Course: BIM");
    fclose($fp);
    echo "Data written successfully.<br>";
} else {
    echo "Unable to open file.<br>";
}
// Read data
$fp = fopen($file, "r");

if ($fp) {
    $data = fread($fp, filesize($file));
    echo "File Content: " . $data . "<br>";
    fclose($fp);
    echo "File closed successfully.<br>";
}

// Display file permissions
echo "File Permissions: " . substr(sprintf("%o", fileperms($file)), -4) . "<br>";

// Change file permissions
if (chmod($file, 0644)) {
    echo "File permissions changed successfully.<br>";
} else {
    echo "Unable to change permissions.<br>";
}

// Rename file
if (rename($file, $newfile)) {
    echo "File renamed successfully.";
} else {
    echo "Unable to rename file.";
}

?>