<html>
<body>
    <h2>Cookie Created Successfully!</h2>
</body>
</html>
<?php
setcookie("username", "beautifull", time() + 3600, "/");
if (isset($_COOKIE["username"])) {
    echo "Welcome " . $_COOKIE["username"];
} else {
    echo "Cookie is not set.";
}
?>