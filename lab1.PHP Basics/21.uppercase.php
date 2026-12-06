<?php
function convertString($str)
{
    $len = strlen($str);

    if ($len < 3)
    {
        return strtoupper($str);
    }
    else
    {
        return substr($str, 0, $len - 3)
             . strtoupper(substr($str, -3));
    }
}

echo convertString("hello");
?>