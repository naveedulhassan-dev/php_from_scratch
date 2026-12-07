<?php

// 01: String
$movie = "SuperMan";
echo var_dump($movie);
echo "<br>";

// 02: Integer
$i = 60;
echo var_dump($i);
echo "<br>";

// 03: Float
$pi = 3.14;
echo var_dump($pi);
echo "<br>";

// 04: Bolean
$a = true;
echo var_dump($a);
echo "<br>";

// 05: Array
$a_rray = ["Ab",12,15];
echo var_dump($a_rray);
echo "<br>";

// 06: Object
class Car {}  $car = new Car();
echo var_dump($car);
echo "<br>";

// 07: Null
$em = null;
echo var_dump($em);
echo "<br>";

// 08: Resource or Object
$connection = ftp_connect ("127.0.0.1") or die("local host not found");
echo var_dump($connection);
echo "<br>";

// 09: Callable
$fn = fn($a) => $a * 2;
echo var_dump($fn);
echo "<br>";

// 10: Iterable
	function show(iterable $items) {}
    
?>