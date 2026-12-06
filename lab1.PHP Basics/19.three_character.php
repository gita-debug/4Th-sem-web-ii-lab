<?php
function addFirst($str)
{
    $first = substr($str, 0, 3);
    return $first . $str . $first;
}

echo addFirst("Python");
?>