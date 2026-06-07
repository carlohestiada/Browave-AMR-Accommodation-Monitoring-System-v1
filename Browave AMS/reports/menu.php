<?php
require_once '../auth/session.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="layout">

<?php include '../includes/sidebar.php'; ?>
<?php include '../includes/header.php'; ?>

<div class="content">

    <h2>Reports</h2>

    <div class="card">

        <p>Select a report:</p>

        <div class="action-group">
            <a class="btn btn-primary" href="employee_report.php">Employee Report</a>
            <a class="btn btn-primary" href="booking_report.php">Booking Report</a>
            <a class="btn btn-primary" href="occupancy_report.php">Occupancy Report</a>
        </div>

    </div>

</div>
</div>

</body>
</html>
