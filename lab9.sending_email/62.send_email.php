
<?php
$success = "";
$error = "";

if (isset($_POST["send"])) {

    $to = trim($_POST["email"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    if (empty($to) || empty($subject) || empty($message)) {
        $error = "All fields are required.";
    }
    elseif (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    }
    else {

        $headers = "From: webmaster@example.com";

        if (mail($to, $subject, $message, $headers)) {
            $success = "Email sent successfully!";
        } else {
            $error = "Email could not be sent.";
        }
    }
}
?>

<html>
<body>

<h2>Send Email Notification</h2>

<form method="POST">

    Recipient Email:
    <input type="email" name="email"><br><br>

    Subject:
    <input type="text" name="subject"><br><br>

    Message:
    <textarea name="message"></textarea><br><br>

    <input type="submit" name="send" value="Send Email">

</form>

<p style="color:green;">
    <?php echo $success; ?>
</p>

<p style="color:red;">
    <?php echo $error; ?>
</p>

</body>
</html>
