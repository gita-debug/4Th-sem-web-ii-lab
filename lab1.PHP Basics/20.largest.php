<?php
function largest($a, $b, $c)
{
    if ($a >= $b && $a >= $c)
    {
        return $a;
    }
    else if ($b >= $a && $b >= $c)
    {
        return $b;
    }
    else
    {
        return $c;
    }
}

echo "Largest number = " . largest(10, 25, 15);
?>