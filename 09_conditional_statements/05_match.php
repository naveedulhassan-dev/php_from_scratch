<?php

$status = 404;
$message =  match ($status) {
    200 => "ok",
    301, 302 => "Redirect",
    404 => "Not Found",
    default => "Unknown",
};

echo $message;

?>