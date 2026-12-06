
<?php
$error = "";
$message = "";

if (isset($_POST["login"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if (empty($username) || empty($password)) {
        $error = "All fields are required.";
    }
    elseif ($username == "admin" && $password == "12345") {
        $message = "Login Successful!";
    }
    else {
        $error = "Invalid username or password.";
    }
}
?>

<html>
<body>

<h2>Login Form</h2>

<form method="POST">
    Username:
    <input type="text" name="username"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    <input type="submit" name="login" value="Login">
</form>

<p style="color:red;"><?php echo $error; ?></p>
<p style="color:green;"><?php echo $message; ?></p>

</body>
</html>
