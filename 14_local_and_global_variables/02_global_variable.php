<?php

$name = "Naveed";
function getName(){
    global $name;
    echo $name;
}

getName();
echo "<br>";

function sayName($name){
    echo $name;
}

sayName($name);
echo "<br>"; echo "<br>";

function n(){
    $a = 1;
    echo $a;

    function m($a){
        echo "m func val: ".$a;

    }
echo "<br>";
m($a);

}

n();
echo "<br>";

?>