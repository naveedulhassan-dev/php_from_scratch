<?php

$users = [
    [1, "Bruce", "bruce@email.com"],
    [2, "Tony", "tony@email.com"],
    [3, "Bucky", "bucky@email.com"],
];

echo "<table border = 1>";
echo "<tr>";
echo "<th>Sr.N</th>";
echo "<th>Name</th>";
echo "<th>Email</th>";
echo "</tr>";

for ($i=0; $i<=count($users)-1; $i++){
    // print_r ($users[$i]);
    // echo "<br>";
    echo "<tr>"; 

    for ($j=0 ; $j<count($users[$i]); $j++){
        echo "<td>";
        print_r ($users[$i][$j]);
        echo "<br>";
        echo "</td>";

    }
    echo "</tr>";
}
echo "</table>";


?>