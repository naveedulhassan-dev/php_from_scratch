<?php

$file = __DIR__ ."/instructions.txt";
$myfile = fopen($file, "r") or die("file doesn;t open");
echo fread($myfile, filesize($file));
fclose($myfile);

?>