
<?php
$success = "";
$error = "";

if (isset($_POST["submit"])) {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    // Server-side validation

    if (empty($name) || empty($email) || empty($phone)
        || empty($subject) || empty($message)) {

        $error = "All fields are required.";

    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {

        $error = "Name must contain only letters.";

    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    }
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {

        $error = "Phone number must contain 10 digits.";

    }
    else {

        // Receiver email address
        $to = "yourname@gmail.com";

        // Email content
        $email_message = "Name: $name\n";
        $email_message .= "Email: $email\n";
        $email_message .= "Phone: $phone\n";
        $email_message .= "Subject: $subject\n";
        $email_message .= "Message: $message\n";

        // Email headers
        $headers = "From: webmaster@example.com\r\n";
        $headers .= "Reply-To: $email\r\n";

        if (mail($to, $subject, $email_message, $headers)) {

            $success = "Your message has been sent successfully!";

        } else {

            $error = "Sorry, your message could not be sent.";

        }
    }
}
?>

<html>
<body>

<h2>Contact Us</h2>

<form method="POST">

    Name:
    <input type="text" name="name"><br><br>

    Email:
    <input type="email" name="email"><br><br>

    Phone Number:
    <input type="text" name="phone"><br><br>

    Subject:
    <input type="text" name="subject"><br><br>

    Message:
    <textarea name="message"></textarea><br><br>

    <input type="submit" name="submit" value="Send Message">

</form>

<p style="color:green;">
    <?php echo $success; ?>
</p>

<p style="color:red;">
    <?php echo $error; ?>
</p>

</body>
</html>
