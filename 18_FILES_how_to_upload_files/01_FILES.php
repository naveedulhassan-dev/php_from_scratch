
<?php

// print_r($_FILES['file_upload']);  // all properties shows through this
$filename = $_FILES['file_upload']['name'];
echo "<br>";
$tmpname = $_FILES['file_upload']['tmp_name'];
echo "<br>";
// echo $_FILES['file_upload']['type'];
// echo "<br>";
// echo $_FILES['file_upload']['error'];
// echo "<br>";
// echo $_FILES['file_upload']['size'];
// echo "<br>";

$destination = "uploads/".$filename;
echo $destination;
move_uploaded_file($tmpname, $destination);

?>
