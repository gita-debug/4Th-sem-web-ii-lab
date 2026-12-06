<?php
function calculate($wins,$draw,$loss)
{
    $points=($wins*3)+($draw*1)+($loss*0);
    return $points;
}
$result=calculate(5,4,3);
echo"total points=". $result;
?>
