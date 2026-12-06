
<?php
session_start();

$timeout = 30;
$message = "";

if (isset($_POST["login"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == "admin" && $password == "12345") {

        $_SESSION["username"] = $username;
        $_SESSION["last_activity"] = time();

    } else {
        $message = "Invalid username or password.";
    }
}

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();

    header("Location: 61.session_timeout.php");
    exit();
}

if (isset($_SESSION["username"])) {

    if (time() - $_SESSION["last_activity"] > $timeout) {

        session_unset();
        session_destroy();

        $message = "Session expired. Please login again.";

    } else {

        $_SESSION["last_activity"] = time();
    }
}
?>

<html>
<body>

<?php if (isset($_SESSION["username"])) { ?>

    <h2>Welcome to Dashboard</h2>

    <?php
    echo "Hello, " . $_SESSION["username"];
    echo "<br>Session is active.";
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
