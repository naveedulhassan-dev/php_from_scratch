<?php
echo "<h3> 01: Indexed Array  </h3>";
$fruits = ["Apple", "Mango", "Guava"];
foreach ($fruits as $fruit) {
    echo $fruit;
    echo "<br>";
}

echo "<h3> 02: Associative Array </h3>";
$user = [
    "name"=> "Bruce", 
    "age"=> 34];
foreach ($user as $key => $value) {
echo "$key: $value";
echo "<br>";
}

echo "<h3> 03: Multidimensional Associative Array </h3>";
$persons = [
    ["name"=> "Bruce", "age"=> 34],
    ["name"=> "Sam", "age"=> 30],
];

foreach ($persons as $p) {
    echo $p["name"]." is " . $p["age"]. " years old.";
    echo "<br>";
}

?>