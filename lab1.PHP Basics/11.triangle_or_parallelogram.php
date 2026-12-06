<?php
function area($b, $h, $shape)
{
    if ($shape == "triangle")
    {
        return 1/2 * $b * $h;
    }
    else if ($shape == "parallelogram")
    {
        return $b * $h;
    }
}

echo "Area of triangle = " . area(8, 4, "triangle");

?>