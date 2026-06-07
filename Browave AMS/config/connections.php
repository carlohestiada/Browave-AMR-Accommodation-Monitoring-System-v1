<?php

function connectionDatabase() {
    global $con;

    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "hrams_db";

    $con = mysqli_connect($host, $user, $pass, $db);

    if (!$con) {
        die("Database Connection Failed");
    }

    return $con;
}
