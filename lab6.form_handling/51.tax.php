
<?php
$error = "";
$income = "";

if (isset($_POST['calculate'])) {
    $income = $_POST['income'] ?? '';
    if ($income == "" || !is_numeric($income) || $income < 0) {
        $error = "Enter a valid annual income.";
    }
    else {
        $income = (float)$income;
        // Tax calculation
        $tax1 = min($income, 1000000) * 0.01;
        $tax2 = max(0, min($income - 1000000, 500000)) * 0.10;

        $tax3 = max(0, min($income - 1500000, 1000000)) * 0.20;

        $tax4 = max(0, min($income - 2500000, 1500000)) * 0.27;

        $tax5 = max(0, $income - 4000000) * 0.29;

        $totalTax = $tax1 + $tax2 + $tax3 + $tax4 + $tax5;

        $netIncome = $income - $totalTax;

        echo "<h3>Income Tax Details</h3>";

        echo "Annual Taxable Income: Rs. "
             . number_format($income, 2) . "<br><br>";

        echo "Tax at 1% = Rs. "
             . number_format($tax1, 2) . "<br>";

        echo "Tax at 10% = Rs. "
             . number_format($tax2, 2) . "<br>";

        echo "Tax at 20% = Rs. "
             . number_format($tax3, 2) . "<br>";

        echo "Tax at 27% = Rs. "
             . number_format($tax4, 2) . "<br>";

        echo "Tax at 29% = Rs. "
             . number_format($tax5, 2) . "<br><br>";

        echo "Total Tax Payable: Rs. "
             . number_format($totalTax, 2) . "<br>";

        echo "Net Income After Tax: Rs. "
             . number_format($netIncome, 2);
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Annual Income Tax Calculator</h2>

<form method="post">

    Annual Taxable Income:
    <input type="number" name="income" min="0" step="any"
    value="<?php echo htmlspecialchars((string)$income); ?>"
    required>

    <br><br>

    <input type="submit" name="calculate" value="Calculate Tax">

</form>

<p style="color:red"><?php echo $error; ?></p>

</body>
</html>
