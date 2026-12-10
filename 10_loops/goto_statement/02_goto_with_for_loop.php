<?php

for($x=1; $x<6; $x++){
    if($x == 3){
        goto loop_break;
    }
    echo $x. "<br>";
}

loop_break:
echo "All the way from loop";

?>