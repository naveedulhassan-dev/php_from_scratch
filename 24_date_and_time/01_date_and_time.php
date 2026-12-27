<?php

echo "<h3>Date</h3>";

echo date("d-m-y");
echo "<br>";
echo date ("D-M-Y");
echo "<br>";
echo date("Dd-Mm-Y");
echo "<br>"; echo "<br>"; 

echo "<h3>Time</h3>";

echo date_default_timezone_get();
echo "<br>";
date_default_timezone_set("Asia/Karachi");
echo date_default_timezone_get();
echo "<br>";
echo date("h:i:s");
echo "<br>";
echo date("h:i:sa");
echo "<br>";
echo date("H:i:s")


?>