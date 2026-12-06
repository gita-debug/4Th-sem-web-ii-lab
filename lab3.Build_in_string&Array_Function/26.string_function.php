<!DOCTYPE html>
<html>
<body>
<form method="post">
    Enter Sentence: <input type="text" name="sentence" required><br><br>
    Search Word: <input type="text" name="search" required><br><br>
    Replace With: <input type="text" name="replace" required><br><br>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit']))
{
    $s = $_POST['sentence'];
    $word = $_POST['search'];
    $replace = $_POST['replace'];

    echo "Characters = " . strlen($s) . "<br>";
    echo "Words = " . str_word_count($s) . "<br>";
    echo "Uppercase = " . strtoupper($s) . "<br>";
    echo "Lowercase = " . strtolower($s) . "<br>";
    echo "Reversed = " . strrev($s) . "<br>";
    echo "Trimmed = " . trim($s) . "<br>";
    echo "Position = " . (strpos($s, $word) !== false ? strpos($s, $word) : "Not found") . "<br>";
    echo "Replaced = " . str_replace($word, $replace, $s);
}
?>
</body>
</html>