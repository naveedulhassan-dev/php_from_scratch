<?php

$x = 20;
echo "Hello <br>";
if($x==20){
    goto jump;
}

echo "Hey <br>";   // goto statement skip this line and direct goes to line 11

jump:
echo "jump from line 6 to current line 12 <br>";

echo "How are u";

?>