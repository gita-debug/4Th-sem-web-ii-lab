<!DOCTYPE html>
<html>
<body>

<form method="post">
    Principal:
    <input type="number" name="p" required><br><br>

    Rate:
    <input type="number" name="r" step="any" required><br><br>

    Time:
    <input type="number" name="t" step="any" required><br><br>

    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if (isset($_POST['submit']))
{
    $p = $_POST['p'];
    $r = $_POST['r'];
    $t = $_POST['t'];

    $si = ($p * $r * $t) / 100;
    $amount = $p + $si;

    echo "Simple Interest = " . $si . "<br>";
    echo "Total Amount = " . $amount;
}
?>

</body>
</html>