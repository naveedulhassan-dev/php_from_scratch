
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" placeholder="Enter file name" name="filename">
        <br> <br>
        <textarea name="content" ></textarea>
        <br> <br>
        <button name="create">create file</button>
    </form>
</body>
</html>

<?php

// $fileName = __DIR__ . "/dummy.txt";
// $content = "this is a dummy file";
// $file = fopen($fileName,"w") or die("file is not created");
// fwrite($file, $content);
// fclose($file);
// echo "file created";

if(isset($_POST["filename"])){
    $file_name = __DIR__ . "/".$_POST["filename"];
    // $file_name = $_POST["filename"]; // this also works
    $content = $_POST["content"];
    $file = fopen($file_name, "w") or die("file is not ceated");
    fwrite($file, $content);
    fclose($file);
    echo "file created";
}


?>



