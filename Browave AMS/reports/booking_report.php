<?php

require_once '../auth/session.php';
require_once '../config/connections.php';

$con = connectionDatabase();

$where = "WHERE 1=1";

if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
    $from = $_GET['from_date'];
    $to   = $_GET['to_date'];

    $where .= " AND b.checkin_date BETWEEN '$from' AND '$to'";
}

if (!empty($_GET['room_number'])) {
    $room = $_GET['room_number'];

    $where .= " AND b.room_number LIKE '%$room%'";
}

if (!empty($_GET['employee'])) {
    $emp = $_GET['employee'];

    $where .= " AND (e.full_name LIKE '%$emp%' OR e.employee_no LIKE '%$emp%')";
}

$bookings = mysqli_query($con, "
    SELECT b.*, e.full_name, e.employee_no
    FROM bookings b
    LEFT JOIN employees e ON e.employee_id = b.employee_id
    $where
    ORDER BY b.created_at DESC
");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Booking Report</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
</head>

<body>

    <div class="layout">

        <?php include '../includes/sidebar.php'; ?>
        <?php include '../includes/header.php'; ?>

        <div class="content">
            <div class="card">

                <form method="GET" class="card" style="margin-bottom:15px;">

                    <div style="display:flex; gap:10px; flex-wrap:wrap;">

                        <input type="date" name="from_date"
                            value="<?= $_GET['from_date'] ?? '' ?>">

                        <input type="date" name="to_date"
                            value="<?= $_GET['to_date'] ?? '' ?>">

                        <input type="text" name="room_number"
                            placeholder="Room Number"
                            value="<?= $_GET['room_number'] ?? '' ?>">

                        <input type="text" name="employee"
                            placeholder="Employee Name / No"
                            value="<?= $_GET['employee'] ?? '' ?>">

                        <button class="btn btn-primary" type="submit">
                            Filter
                        </button>

                        <a href="booking_report.php" class="btn">
                            Reset
                        </a>

                    </div>

                </form>

                <table id="bookingReportTable" width="100%" cellpadding="8" class="display">

                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Room</th>
                            <th>Check-In</th>
                            <th>Check-Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($bookings)): ?>
                            <?php
                            $statusClass = 'status-pending';
                            switch (strtolower($row['booking_status'])) {
                                case 'checked-in':
                                    $statusClass = 'status-checked-in';
                                    break;
                                case 'checked-out':
                                    $statusClass = 'status-checked-out';
                                    break;
                                case 'inactive':
                                case 'cancelled':
                                    $statusClass = 'status-inactive';
                                    break;
                                case 'active':
                                    $statusClass = 'status-active';
                                    break;
                                default:
                                    $statusClass = 'status-pending';
                                    break;
                            }
                            ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($row['employee_no']) ?> -
                                    <?= htmlspecialchars($row['full_name']) ?>
                                </td>

                                <td><?= htmlspecialchars($row['room_number']) ?></td>
                                <td><?= htmlspecialchars($row['checkin_date']) ?></td>
                                <td><?= htmlspecialchars($row['checkout_date']) ?></td>
                                <td>
                                    <span class="status-pill <?= $statusClass ?>">
                                        <?= htmlspecialchars($row['booking_status']) ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endwhile; ?>
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</body>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<style>
/* Minimalist DataTables styling */
.dataTables_wrapper {
    margin-top: 15px;
}
.dataTables_length, .dataTables_filter {
    font-size: 13px;
    color: #6b7280;
    margin-bottom: 12px;
}
.dataTables_filter input {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 13px;
}
.dataTables_info {
    font-size: 13px;
    color: #6b7280;
    padding: 12px 0;
}
.paginate_button {
    padding: 6px 10px;
    margin: 0 3px;
    border: 1px solid #ddd;
    background: #fff;
    color: #2563eb;
    cursor: pointer;
    border-radius: 6px;
    font-size: 13px;
    transition: all 0.2s ease;
}
.paginate_button:hover:not(.disabled) {
    background: #f0f4f8;
    border-color: #2563eb;
}
.paginate_button.current {
    background: #2563eb;
    color: #fff;
    border-color: #2563eb;
    font-weight: 600;
}
.paginate_button.disabled {
    color: #999;
    cursor: not-allowed;
    opacity: 0.5;
}
</style>

<script>
$(document).ready(function() {
    $('#bookingReportTable').DataTable({
        pageLength: 10,
        language: {
            lengthMenu: "Show _MENU_ entries",
            search: "Search:",
            info: "Showing _START_ to _END_ of _TOTAL_ bookings",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        }
    });
});
</script>

</html>