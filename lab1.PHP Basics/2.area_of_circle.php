<?php
define("PI", 3.14);

function area($r)
{
    return PI * $r * $r;
}

echo "Area of circle = " . round(area(2.5));
?>