<?php

$y=1;
do {
    if($y==8){
        goto outside;
    }

    echo $y ."<br>";
    $y++;
} while ($y <= 10);

outside:
echo "Broken";

?>