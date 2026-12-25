<?php

$user = ["name"=>"Naveed", "age"=>30, "country"=>"Pakistan"];
$usertojson = json_encode($user);
echo $usertojson;
echo "<br>";

// Json to php array

$data = '{"name":"Naveed","age":30,"country":"Pakistan"}';
$data_to_php_arr = json_decode($data, true);
print_r($data_to_php_arr);

?>