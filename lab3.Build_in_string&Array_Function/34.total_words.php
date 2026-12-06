<!DOCTYPE html>
<html>
<body>

<form method="post">
    Enter Sentence:
    <input type="text" name="sentence" required>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit']))
{
    $sentence = strtolower(trim($_POST['sentence']));

    $words = str_word_count($sentence, 1);

    $total = count($words);

    $frequency = array_count_values($words);

    echo "<br>Total Words = " . $total;

    echo "<br><br>Word Frequency:<br>";

    foreach ($frequency as $word => $count)
    {
        echo $word . " = " . $count . "<br>";
    }
}
?>

</body>
</html>