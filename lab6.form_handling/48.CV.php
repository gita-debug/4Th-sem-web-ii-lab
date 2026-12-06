
<?php
$error = "";
$message = "";

if (isset($_POST['upload'])) {

    $file = $_FILES['cv'];

    $filename = $file['name'];
    $tmpname = $file['tmp_name'];
    $size = $file['size'];

    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    $allowed = ['pdf', 'doc', 'docx'];

    if ($file['error'] != UPLOAD_ERR_OK) {
        $error = "File upload failed.";
    }
    elseif (!in_array($ext, $allowed)) {
        $error = "Only PDF, DOC and DOCX files are allowed.";
    }
    elseif ($size > 1024 * 1024) {
        $error = "File size must not exceed 1 MB.";
    }
    else {

        if (!is_dir("uploads")) {
            mkdir("uploads");
        }

        $newname = uniqid() . "." . $ext;

        if (move_uploaded_file($tmpname, "uploads/" . $newname)) {
            $message = "CV uploaded successfully.";
        } else {
            $error = "Unable to upload CV.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Upload Your CV</h2>

<form method="post" enctype="multipart/form-data">

    Select CV:
    <input type="file" name="cv" required>
    <br><br>

    <input type="submit" name="upload" value="Upload CV">

</form>

<p style="color:red"><?php echo $error; ?></p>
<p style="color:green"><?php echo $message; ?></p>

</body>
</html>
