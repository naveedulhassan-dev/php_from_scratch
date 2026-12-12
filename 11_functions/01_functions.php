<?php

// 1. Built-in (Predefined) Functions

echo "<h2> 1. Built-in (Predefined) Functions </h2>";
echo strlen("Hell0"); echo "<br>";
echo date("d-m-Y");   echo "<br>";

// 2. User-defined Functions
echo "<h2> 2. User-defined Functions </h2>";

function Great(){
    echo "Hello!";
}

Great();

// 3. Functions with Parameters / Arguments
echo "<h2> 3. Functions with Parameters / Arguments </h2>";

function add($a,$b){
    return $a + $b;

}

echo add(6,6);

// Pass by value vs. pass by reference:
echo "<h2> Pass by value vs. pass by reference </h2>";

$n = 2;
$m = 5;
function addone($num){      /* by value: original unchanged */
     $num++;  
     return $num;
}

function addoneRef(&$num){      /*  by reference: original changed */
     $num++;             
     return $num;
}

echo addone($n); echo "<br>";
echo addoneRef($m); echo "<br>";
echo $m;   echo "<br>";
echo $n;   echo "<br>";

// Variable-length arguments (variadic)
echo "<h2> Variable-length arguments (variadic) </h2>";

function sum(...$numbers) {
    return array_sum($numbers);
}
echo sum(1, 2, 3, 4);     echo "<br>"; // 10   

// 4. Anonymous Functions (Closures)
echo "<h2> 4. Anonymous Functions (Closures) </h2>";

$gereat = function($name){
    return $name.": Hello" ;
};

echo $gereat("Bruce");

// 5. Arrow Functions (PHP 7.4+)
echo "<h2> 5. Arrow Functions (PHP 7.4+) </h2>";

$add3 = fn($n)=> $n+3;
echo $add3(2);

// 6. Recursive Functions
echo "<h2> 6. Recursive Functions </h2>";

function factorial($n) {
    if ($n <= 1) return 1;
    return $n * factorial($n - 1);
}
echo factorial(5); // 120

// 7. Variable Functions
echo "<h2> 7. Variable Functions </h2>";

function sayHi() { echo "Hi!"; }
$fn = "sayHi";
$fn(); // Hi!


// 8. Callback Functions
echo "<h2> 8. Callback Functions </h2>";

$nums = [1, 2, 3, 4];
$doubled = array_map(fn($n) => $n * 2, $nums);
print_r($doubled);  echo "<br>"; // [2, 4, 6, 8]

// Variable Scope in Functions
echo "<h2> Variable Scope in Functions </h2>";

$l=30;
function T(){
   global $l;
   echo $l;
}
T();





?>