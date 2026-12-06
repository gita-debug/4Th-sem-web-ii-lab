
<?php
$courses = [
    'bca' => 'BCA',
    'bim' => 'BIM',
    'bit' => 'BIT'
];

$error = [];

$name = $address = $username = $email = "";
$password = $website = $phone = "";
$gender = $course = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1. Name Validation
    $name = trim($_POST['name'] ?? '');

    if ($name == "") {
        $error['name'] = "Enter name.";
    }
    elseif (!preg_match('/^[A-Za-z ]+$/', $name)) {
        $error['name'] = "Enter a valid name.";
    }

    // 2. Address Validation
    $address = trim($_POST['address'] ?? '');

    if ($address == "") {
        $error['address'] = "Enter address.";
    }

    // 3. Username Validation
    $username = trim($_POST['username'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9_]{4,15}$/', $username)) {
        $error['username'] = "Username must be 4-15 characters.";
    }

    // 4. Email Validation
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error['email'] = "Enter a valid email.";
    }

    // 5. Password Validation
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9]).{8,}$/', $password)) {
        $error['password'] = "Password must contain uppercase, lowercase, number and at least 8 characters.";
    }

    // 6. Website Validation
    $website = trim($_POST['website'] ?? '');

    if (!filter_var($website, FILTER_VALIDATE_URL)) {
        $error['website'] = "Enter a valid website URL.";
    }

    // 7. Phone Validation
    $phone = trim($_POST['phone'] ?? '');

    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error['phone'] = "Enter a valid 10-digit phone number.";
    }

    // 8. Gender Validation
    $gender = $_POST['gender'] ?? '';

    if (!in_array($gender, ['Male', 'Female', 'Other'])) {
        $error['gender'] = "Select your gender.";
    }

    // 9. Course Validation
    $course = $_POST['course'] ?? '';

    if (!array_key_exists($course, $courses)) {
        $error['course'] = "Select your course.";
    }

    // Final Validation
    if (empty($error)) {
        echo "<p style='color:green;'>Registration Successful!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Registration Form</h2>

<form method="post">

    Name:<br>
    <input type="text" name="name"
    value="<?php echo htmlspecialchars($name); ?>">
    <span style="color:red"><?php echo $error['name'] ?? ''; ?></span>
    <br>
    Address:<br>
    <input type="text" name="address"
    value="<?php echo htmlspecialchars($address); ?>">
    <span style="color:red"><?php echo $error['address'] ?? ''; ?></span>
    <br>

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

    Password:<br>
    <input type="password" name="password">
    <span style="color:red"><?php echo $error['password'] ?? ''; ?></span>
    <br>

    Website:<br>
    <input type="text" name="website"
    value="<?php echo htmlspecialchars($website); ?>">
    <span style="color:red"><?php echo $error['website'] ?? ''; ?></span>
    <br>

    Phone:<br>
    <input type="text" name="phone"
    value="<?php echo htmlspecialchars($phone); ?>">
    <span style="color:red"><?php echo $error['phone'] ?? ''; ?></span>
    <br>

    Gender:<br>
    <input type="radio" name="gender" value="Male"
    <?php echo ($gender == 'Male') ? 'checked' : ''; ?>> Male

    <input type="radio" name="gender" value="Female"
    <?php echo ($gender == 'Female') ? 'checked' : ''; ?>> Female

    <input type="radio" name="gender" value="Other"
    <?php echo ($gender == 'Other') ? 'checked' : ''; ?>> Other

    <span style="color:red"><?php echo $error['gender'] ?? ''; ?></span>
    <br>

    Course:<br>
    <select name="course">
        <option value="">Select Course</option>

        <?php foreach ($courses as $key => $value) { ?>
            <option value="<?php echo $key; ?>"
            <?php echo ($course == $key) ? 'selected' : ''; ?>>
                <?php echo $value; ?>
            </option>
        <?php } ?>
    </select>

    <span style="color:red"><?php echo $error['course'] ?? ''; ?></span>
    <br>
    <input type="submit" name="register" value="Register">

</form>

</body>
</html>
