<!DOCTYPE html>
<html>
<body>
<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Sentence: <input type="text" name="sentence" required><br><br>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $sentence = $_POST['sentence'];

    $name = ucwords(strtolower(trim($name)));
    $email = strtolower(trim($email));

    $clean = strtolower(preg_replace('/[^a-z0-9]/i', '', $sentence));
    $reverse = strrev($clean);

    echo "Processed Name = " . $name . "<br>";
    echo "Processed Email = " . $email . "<br>";
    echo "Word Count = " . str_word_count(trim($sentence)) . "<br>";

    if ($clean == $reverse)
        echo "Palindrome = Yes";
    else
        echo "Palindrome = No";
}
?>
</body>
</html>