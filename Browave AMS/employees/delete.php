<?php

require_once '../auth/session.php';
require_once '../config/connections.php';

$con = connectionDatabase();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // log attempt for debugging
    $logLine = sprintf(
        "%s | DELETE_ATTEMPT | method=%s | id=%s | referer=%s\n",
        date('Y-m-d H:i:s'),
        $_SERVER['REQUEST_METHOD'],
        $id,
        isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '-'
    );
    @file_put_contents(__DIR__ . '/delete.log', $logLine, FILE_APPEND | LOCK_EX);

    $stmt = mysqli_prepare($con, "DELETE FROM employees WHERE employee_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $success = mysqli_stmt_execute($stmt);

    if ($success) {
        $_SESSION['success'] = "Employee deleted successfully.";
    } else {
        $_SESSION['error'] = "Unable to delete employee: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
    header("Location: list.php");
    exit();

} else {
    // Reject non-POST requests to avoid accidental deletes via GET
    header("Location: list.php");
    exit();
}