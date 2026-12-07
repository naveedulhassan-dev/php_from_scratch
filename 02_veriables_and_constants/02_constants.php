<?php

// There is two ways to declare constants in php
// 01: using const keyword.  declaring a constant with uppercase letters is a good practice

const NAME = "Bruce Wayne";
echo "My Name is ".NAME ;          // (.) is a concatination operator in php
echo "<br>" ;

// 02: Through define()

define("pi", "3.14");
echo "The value of pi is ".pi ;

?>