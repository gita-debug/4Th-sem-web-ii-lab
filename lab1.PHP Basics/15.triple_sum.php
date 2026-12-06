<?php
function sum($a, $b)
{
    if ($a == $b)
    {
        return 3 * ($a + $b);
    }
    else
    {
        return $a + $b;
    }
}

echo "Result = " . sum(5, 5);
?>