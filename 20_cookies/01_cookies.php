<?php

setcookie("username", "Naveed", time()+3600);
print_r($_COOKIE);  // first time needs to reload the page
echo "<br>";

if(isset($_COOKIE["username"])){
echo "current cookie is " . $_COOKIE["username"];  // first time needs to reload the page
}

else {
    echo "cookie is not set";
}

setcookie("color", "Red")

?>