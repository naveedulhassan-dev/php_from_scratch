<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" name="user" placeholder="enter cookie name">
        <br>
        <br>
        <button name="button" value="set" >Set Cookie</button>
        <br>
        <button name="button" value="display" >Dispaly Cookie</button>
        <br>
        <button name="button" value="delete" >Delete Cookie</button>
    </form>
</body>
</html>

<?php

if(isset($_POST["button"])){
    if($_POST["button"]=='set'){
        $val = $_POST['user'];
        setcookie("user", $val);
        echo "cookie is set";
    }

    if($_POST["button"]=='display'){
       echo $_COOKIE["user"];
    }

     if($_POST["button"]=='delete'){
        setcookie('user', null);
    }
}

// if(isset($_POST["button"])){
    // if($_POST["button"]=='display'){
    //    echo $_COOKIE["user"];
    // }
// }


// if(isset($_POST["button"])){
    // if($_POST["button"]=='delete'){
    //     setcookie('user', null);
    // }
// }

?>