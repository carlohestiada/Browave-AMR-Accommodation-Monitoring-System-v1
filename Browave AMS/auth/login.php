<?php

session_start();
require_once '../config/connections.php';

$con = connectionDatabase();

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare(
        $con,
        "SELECT * FROM users WHERE username=? AND password=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $username,
        $password
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if($row = mysqli_fetch_assoc($result)){

        $_SESSION['user_id']  = $row['user_id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['role']     = $row['role'];

        header("Location: ../dashboard.php");
        exit();
    }

    $_SESSION['error'] = "Invalid username or password";
    header("Location: ../index.php");
    exit();
}