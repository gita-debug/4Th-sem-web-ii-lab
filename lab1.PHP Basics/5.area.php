<?php
function triangle($b,$h)
{
    $area=1/2*($b*$h);
    return $area;
}
$area=triangle(8,4);
echo"area of triangle =".$area;
?>
