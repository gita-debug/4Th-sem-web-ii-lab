
<?php
$error = "";
$message = "";

if (isset($_POST['upload'])) {

    $file = $_FILES['image'];

    $filename = $file['name'];
    $tmpname = $file['tmp_name'];
    $size = $file['size'];

    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    $allowed = ['png', 'jpg', 'jpeg'];

    if ($file['error'] != UPLOAD_ERR_OK) {
        $error = "Image upload failed.";
    }
    elseif (!in_array($ext, $allowed)) {
        $error = "Only PNG, JPG and JPEG images are allowed.";
    }
    elseif ($size > 500 * 1024) {
        $error = "Image size must not exceed 500 KB.";
    }
    elseif (getimagesize($tmpname) === false) {
        $error = "Invalid image file.";
    }
    else {

        if (!is_dir("uploads")) {
            mkdir("uploads");
        }

        $newname = uniqid() . "." . $ext;

        if (move_uploaded_file($tmpname, "uploads/" . $newname)) {
            $message = "Profile image uploaded successfully.";
        } else {
            $error = "Unable to upload image.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Upload Profile Image</h2>

<form method="post" enctype="multipart/form-data">

    Select Image:
    <input type="file" name="image" required>
    <br><br>

    <input type="submit" name="upload" value="Upload Image">

</form>

<p style="color:red"><?php echo $error; ?></p>
<p style="color:green"><?php echo $message; ?></p>

</body>
</html>
