<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="sysfile">
        <br> <br>
        <button >Read File</button>
    </form>
</body>
</html>

<?php

if(isset($_FILES["sysfile"])){
    // print_r($_FILES["sysfile"]);
   $file = $_FILES["sysfile"]["tmp_name"];
   $myfile = fopen($file, "r") or die("file doesn;t open");
   echo fread($myfile, filesize($file));
   fclose($myfile);
}

?>