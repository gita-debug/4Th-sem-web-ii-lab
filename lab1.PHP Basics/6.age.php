<?php
function age($y)
{
    $days = $y * 365;
    return $days;
}

$days = age(20);
echo "Age in days = " . $days;
?>