<?php

require_once '../auth/session.php';
require_once '../config/connections.php';

$con = connectionDatabase();

$id = $_GET['id'];

mysqli_query(
    $con,
    "UPDATE bookings
     SET booking_status='Checked-Out'
     WHERE booking_id='$id'"
);

header("Location: history.php");
exit();