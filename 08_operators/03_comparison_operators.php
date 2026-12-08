<?php

$x = 4;
$y = 5;

//var_dump() is the best choice while learning or debugging because it shows both the type and the value.

var_dump ($x == $y);     /* Equal (value only)  */              echo "<br>"; 
var_dump ($x === $y);    /* Identical (value and type)  */      echo "<br>";
var_dump ($x != $y);     /* Not equal  */                       echo "<br>";
var_dump ($x <> $y);     /* Not equal  */                       echo "<br>";
var_dump ($x !== $y);    /* Not identical  */                   echo "<br>";
var_dump ($x < $y);      /* Less Than  */                       echo "<br>";
var_dump ($x > $y);      /* Greater than  */                    echo "<br>";
var_dump ($x <= $y);     /* Less than or equal  */              echo "<br>";
var_dump ($x >= $y);     /* Greater than or equal  */           echo "<br>";
echo $x <=> $y;          /* Spaceship (returns -1, 0, or 1) */

/* The <=> operator is called the spaceship operator (PHP 7+). It compares two values and returns an integer:

-1 if the left side is less than the right
0 if both are equal
1 if the left side is greater than the right

echo 5 <=> 10;   // -1
echo 10 <=> 10;  // 0
echo 15 <=> 10;  // 1 */


?>