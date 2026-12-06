<!DOCTYPE html>
<html>
<body>
<form method="post">
    First String: <input type="text" name="s1" required><br><br>
    Second String: <input type="text" name="s2" required><br><br>
    Search Word: <input type="text" name="word" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit']))
{
    $s1 = $_POST['s1'];
    $s2 = $_POST['s2'];
    $word = $_POST['word'];
    $email = $_POST['email'];

    echo "Comparison = " . strcmp($s1, $s2) . "<br>";

    echo "Search Position = ";
    echo (strpos($s1, $word) !== false ? strpos($s1, $word) : "Not found");
    echo "<br>";

    echo "Substring = " . substr($s1, 0, 3) . "<br>";

    $parts = explode("@", $email);
    echo "Username = " . $parts[0] . "<br>";
    echo "Domain = " . $parts[1];
}
?>
</body>
</html>