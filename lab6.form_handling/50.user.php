
<?php
$file = "users.csv";
$error = [];
$username = $email = $dob = $phone = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    if (!preg_match('/^[a-zA-Z0-9_]{4,15}$/', $username)) {
        $error['username'] = "Enter a valid username.";
    }
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error['email'] = "Enter a valid email address.";
    }
    $dob = $_POST['dob'] ?? '';
    $date = DateTime::createFromFormat('Y-m-d', $dob);
    if (!$date || $date->format('Y-m-d') != $dob ||
        $date > new DateTime()) {
        $error['dob'] = "Enter a valid date of birth.";
    }
    $phone = trim($_POST['phone'] ?? '');
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error['phone'] = "Enter a valid 10-digit phone number.";
    }
    if (empty($error)) {
        $fp = fopen($file, "a");
        if ($fp) {
            fputcsv($fp, [$username, $email, $dob, $phone]);
            fclose($fp);
            echo "<p style='color:green;'>Registration Successful!</p>";
            $username = $email = $dob = $phone = "";
        } else {
            echo "Unable to store user information.";
        }}}
?>
<!DOCTYPE html>
<html>
<body>
<h2>User Registration Form</h2>
<form method="post">
    Username:<br>
    <input type="text" name="username"
    value="<?php echo htmlspecialchars($username); ?>">
    <span style="color:red"><?php echo $error['username'] ?? ''; ?></span>
    <br>
    Email:<br>
    <input type="text" name="email"
    value="<?php echo htmlspecialchars($email); ?>">
    <span style="color:red"><?php echo $error['email'] ?? ''; ?></span>
    <br>
    Date of Birth:<br>
    <input type="date" name="dob"
    value="<?php echo htmlspecialchars($dob); ?>">
    <span style="color:red"><?php echo $error['dob'] ?? ''; ?></span>
    <br>
    Phone:<br>
    <input type="text" name="phone"
    value="<?php echo htmlspecialchars($phone); ?>">
    <span style="color:red"><?php echo $error['phone'] ?? ''; ?></span>
    <br>
    <input type="submit" name="register" value="Register">
</form>
</body>
</html>
