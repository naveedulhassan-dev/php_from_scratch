<?php


$age = 20;
$hasId = true;

if ($age >= 18 && $hasId) {
    echo "Entry allowed";      
    echo "<br>";
}

if ($age < 13 || $age = 65) {
    echo "Discount applies";   
    echo "<br>";
}

if (!$hasId) {
    echo "ID required";        
    echo "<br>";
}

var_dump(true xor false);   echo "<br>";    // bool(true)      
var_dump(true xor true);   echo "<br>";    // bool(false)

?>