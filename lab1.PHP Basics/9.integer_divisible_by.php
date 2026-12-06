<?php
function divisible($n)
{
    if ($n % 5 == 0)
    {
        return true;
    }
    else
    {
        return false;
    }
}

var_dump(divisible(25));
//var_dump(divisible(12));
?>
