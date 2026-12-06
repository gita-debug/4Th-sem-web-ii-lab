<?php
function cars($people)
{
    return ceil($people / 5);
}

echo "Cars required = " . cars(12);
?>