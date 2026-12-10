<?php

$a=1;
while ($a <= 8) {
    if($a == 4){
        goto outside;
    }
    echo $a." <br>";
    $a++;

}

  outside:
  echo "While is broken!";

?>