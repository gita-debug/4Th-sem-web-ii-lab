<?php
function checkAge($age)
{
    try
    {
        if ($age < 20)
        {
            throw new Exception("Age must be 18 or above.");
        }

        echo "Valid Age.<br>";
    }
    catch (Exception $e)
    {
        echo "Error: " . $e->getMessage() . "<br>";
    }
    finally
    {
        echo "Age checking completed.";
    }
}

checkAge(16);
?>