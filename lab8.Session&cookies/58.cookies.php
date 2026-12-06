
<?php
if (isset($_POST["create"])) {
    setcookie("username", "Gita", time() + 3600, "/");
    $message = "Cookie created successfully. Refresh the page to access it.";
}

if (isset($_POST["delete"])) {
    setcookie("username", "", time() - 3600, "/");
    $message = "Cookie destroyed successfully.";
}
?>

<html>
<body>

<h2>Cookie Operations</h2>

<?php
if (isset($_COOKIE["username"])) {
    echo "Cookie Value: " . $_COOKIE["username"];
} else {
    echo "Cookie is not available.";
}

if (isset($message)) {
    echo "<p>$message</p>";
}
?>

<form method="POST">
    <button type="submit" name="create">Create Cookie</button>
    <button type="submit" name="delete">Destroy Cookie</button>
</form>

</body>
</html>
