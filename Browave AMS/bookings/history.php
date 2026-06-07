<?php

require_once '../auth/session.php';
require_once '../config/connections.php';

$con = connectionDatabase();

$bookings = mysqli_query(
    $con,
    "SELECT
        b.*,
        e.employee_no,
        e.full_name
    FROM bookings b
    INNER JOIN employees e
        ON e.employee_id = b.employee_id
    ORDER BY b.booking_id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking History</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="layout">

<?php include '../includes/sidebar.php'; ?>
<?php include '../includes/header.php'; ?>
<div class="content">

            <?php if (isset($_SESSION['success'])): ?>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: <?= json_encode($_SESSION['success']) ?>,
                        confirmButtonColor: '#2563eb'
                    });
                </script>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

<div style="display:flex;justify-content:space-between;">
    <a href="add.php" class="btn btn-primary">
        New Booking
    </a>
</div>

<br>

<div class="card">

<table id="bookingsTable" width="100%" class="display">

<thead>
    <tr>
        <th>Employee</th>
        <th>Room</th>
        <th>Check-In</th>
        <th>Check-Out</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
</thead>

<tbody>
    <?php while($row = mysqli_fetch_assoc($bookings)): ?>

    <tr>

    <td><?= htmlspecialchars($row['full_name']) ?></td>

    <td><?= htmlspecialchars($row['room_number']) ?></td>

    <td><?= $row['checkin_date'] ?></td>

    <td><?= $row['checkout_date'] ?></td>

    <td>
        <span class="status-pill <?= $row['booking_status'] == 'Checked-In' ? 'status-checked-in' : ($row['booking_status'] == 'Checked-Out' ? 'status-checked-out' : 'status-pending') ?>">
            <?= htmlspecialchars($row['booking_status']) ?>
        </span>
    </td>

    <td>
        <div class="action-group">
            <a class="btn" href="edit.php?id=<?= $row['booking_id'] ?>">Edit</a>
            <a class="btn btn-success" href="checkin.php?id=<?= $row['booking_id'] ?>">Check-In</a>
            <a class="btn btn-warning" href="checkout.php?id=<?= $row['booking_id'] ?>">Check-Out</a>
        </div>
    </td>

    </tr>

    <?php endwhile; ?>
</tbody>

</table>

</div>

</div>
</div>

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
    $('#bookingsTable').DataTable({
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

</body>
</html>