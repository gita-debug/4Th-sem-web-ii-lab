<?php
function Length($a, $b)
{
    if (strlen($a) == strlen($b))
    {
        return true;
    }
    else
    {
        return false;
    }
}

$result = Length("Hello", "World");
var_dump($result);
?>