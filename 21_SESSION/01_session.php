<?php

session_start();
$_SESSION["username"] = "Bruce";
$_SESSION["email"] = "bruce@gmail.com";
echo $_SESSION["username"];
echo "<br>";
echo $_SESSION["email"];

?>