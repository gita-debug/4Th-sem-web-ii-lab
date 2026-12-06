<?php
function findIndex($arr, $str)
{
    return array_search($str, $arr);
}

$arr = array("Apple", "Mango", "Banana");
echo "Index = " . findIndex($arr, "Mango");
?>