
<?php
session_start();

$message = "";

if (isset($_POST["login"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == "admin" && $password == "12345") {

        $_SESSION["username"] = $username;
        setcookie("username", $username, time() + 3600, "/");

        $message = "Login Successful!";
    } else {
        $message = "Invalid username or password.";
    }
}

if (isset($_POST["logout"])) {

    session_unset();
    session_destroy();

    setcookie("username", "", time() - 3600, "/");

    header("Location: 60.session_cookie.php");
    exit();
}
?>

<html>
<body>

<?php if (isset($_SESSION["username"])) { ?>

    <h2>Welcome to Dashboard</h2>

    <?php
    echo "Hello, " . $_SESSION["username"];
    ?>

    <form method="POST">
        <button type="submit" name="logout">Logout</button>
    </form>

<?php } else { ?>

    <h2>Login Form</h2>

    <form method="POST">
        Username:
        <input type="text" name="username"><br><br>

        Password:
        <input type="password" name="password"><br><br>

        <button type="submit" name="login">Login</button>
    </form>

    <p><?php echo $message; ?></p>

<?php } ?>

</body>
</html>
