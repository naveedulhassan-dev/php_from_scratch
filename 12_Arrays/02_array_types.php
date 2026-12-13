<?php

// 01: Indexed Array 
// Keys are numbers, starting from 0 automatically.
echo "<h3> 01: Indexed Array  </h3>";
$users = ["Naveed","Awais","Bilal"];
echo $users[0];
echo "<br>";

// 02: Associative Array
// Keys are names (strings) that you define. Useful when each value has a meaningful label.
echo "<h3> 02: Associative Array </h3>";

$person = [
    "name"=> "Bruce",
    "age"=> 30,
    "city"=> "New York"
];

echo $person["city"];
echo "<br>";

// 03: Multidimensional Array
// An array that contains one or more arrays inside it. Think of it like a table with rows and columns.
echo "<h3> 03: Multidimensional Associative Array </h3>";

$students = [
    ["Naveed",30,"Lahore"],
    ["Awais", 28, "Okara"],
    ["Bilal",29,"Pattoki"]
];

echo $students[2][0];
echo "<br>";
echo "<br>";

$employees = [
    ["name"=> "Bruce", "age"=> 30],
    ["name"=> "John", "age"=> 34],
];

echo $employees[1]["age"];




?>