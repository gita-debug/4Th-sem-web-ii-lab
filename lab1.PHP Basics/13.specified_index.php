<?php
function getValue($arr, $index)
{
    return $arr[$index];
}

$arr = array(10, 20, 30, 40);
echo "Value of specified array = " . getValue($arr, 2);
?>