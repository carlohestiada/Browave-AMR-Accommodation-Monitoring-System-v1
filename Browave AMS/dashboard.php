<?php

require_once 'auth/session.php';
require_once 'config/connections.php';

$con = connectionDatabase();

// Total Employees
$totalEmployees = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(*) as total FROM employees")
)['total'];

// Total Bookings
$totalBookings = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(*) as total FROM bookings")
)['total'];

// Active Employees
$activeEmployees = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(*) as total FROM employees WHERE status='Active'")
)['total'];

// Inactive Employees
$inactiveEmployees = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(*) as total FROM employees WHERE status='Inactive'")
)['total'];

// Pending Bookings
$pendingBookings = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(*) as total FROM bookings WHERE booking_status='Pending'")
)['total'];

// Active Bookings
$activeBookings = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(*) as total FROM bookings WHERE booking_status='Checked-In'")
)['total'];

// Today Check-In
$todayCheckIn = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(*) as total FROM bookings WHERE checkin_date = CURDATE()")
)['total'];

// Today Check-Out
$todayCheckOut = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT COUNT(*) as total FROM bookings WHERE checkout_date = CURDATE()")
)['total'];

// Recent Bookings
$recentBookings = mysqli_query(
    $con,
    "SELECT b.*, e.full_name
     FROM bookings b
     LEFT JOIN employees e ON e.employee_id = b.employee_id
     ORDER BY b.booking_id DESC
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
</head>

<body>

    <div class="layout">

        <?php include 'includes/sidebar.php'; ?>
        <?php include 'includes/header.php'; ?>

            <div class="content">
                <p>Welcome, <b><?php echo $_SESSION['fullname']; ?></b></p>

                <!-- LIVE CLOCK -->
                <div id="clock"></div>

                <br>

                <!-- STATS CARDS -->
                <div class="stats-grid">

                    <div class="stat-card">
                        <h3><?= $totalEmployees ?></h3>
                        <p>Total Employees</p>
                    </div>

                    <div class="stat-card">
                        <h3><?= $totalBookings ?></h3>
                        <p>Total Bookings</p>
                    </div>

                    <div class="stat-card">
                        <h3><?= $activeBookings ?></h3>
                        <p>Active Bookings</p>
                    </div>

                    <div class="stat-card">
                        <h3><?= $todayCheckIn ?></h3>
                        <p>Today Check-In</p>
                    </div>

                    <div class="stat-card">
                        <h3><?= $todayCheckOut ?></h3>
                        <p>Today Check-Out</p>
                    </div>

                </div>

                <br>

                <div class="card">

                    <h3>Recent Bookings</h3>

                    <table id="recentBookingsTable" width="100%" cellpadding="8" class="display">

                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Room</th>
                                <th>Check-In</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($recentBookings)): ?>

                                <tr>
                                <td><?= htmlspecialchars($row['full_name']) ?></td>
                                <td><?= htmlspecialchars($row['room_number']) ?></td>
                                <td><?= htmlspecialchars($row['checkin_date']) ?></td>
                                <td>
                                    <span class="status-pill <?= $row['booking_status'] == 'Checked-In' ? 'status-checked-in' : ($row['booking_status'] == 'Checked-Out' ? 'status-checked-out' : 'status-pending') ?>">
                                        <?= htmlspecialchars($row['booking_status']) ?>
                                    </span>
                                </td>

                            <?php endwhile; ?>
                        </tbody>

                    </table>

                </div>
            </div>

        </div>

    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- script clock -->
    <script>
        function updateClock() {
            const now = new Date();

            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };

            const date = now.toLocaleDateString('en-US', options);
            const time = now.toLocaleTimeString();

            document.getElementById("clock").innerHTML =
                date + " | " + time;
        }

        setInterval(updateClock, 1000);
        updateClock();

        // Initialize DataTables
        $(document).ready(function() {
            $('#recentBookingsTable').DataTable({
                "pageLength": 5,
                "language": {
                    "lengthMenu": "Show _MENU_ entries",
                    "search": "Search bookings:"
                }
            });
        });
    </script>
</body>

</html>