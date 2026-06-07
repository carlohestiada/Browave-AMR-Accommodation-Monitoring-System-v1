<?php

require_once '../auth/session.php';
require_once '../config/connections.php';

$con = connectionDatabase();

$id = $_GET['id'];

$bookingResult = mysqli_query(
    $con,
    "SELECT * FROM bookings WHERE booking_id = '$id'"
);

$booking = mysqli_fetch_assoc($bookingResult);

$employees = mysqli_query(
    $con,
    "SELECT * FROM employees
     WHERE status='Active'
     ORDER BY full_name"
);

if (isset($_POST['update'])) {
    $employee_id = $_POST['employee_id'];
    $room_number = $_POST['room_number'];
    $checkin_date = $_POST['checkin_date'];
    $checkout_date = $_POST['checkout_date'];
    $remarks = $_POST['remarks'];
    $booking_status = $_POST['booking_status'];

    $result = mysqli_query(
        $con,
        "UPDATE bookings SET
            employee_id='$employee_id',
            room_number='$room_number',
            checkin_date='$checkin_date',
            checkout_date='$checkout_date',
            remarks='$remarks',
            booking_status='$booking_status'
         WHERE booking_id='$id'"
    );

    if ($result) {
        $_SESSION['success'] = "Booking updated successfully!";
    } else {
        $_SESSION['error'] = "Unable to update booking. Please try again.";
    }

    header("Location: edit.php?id=$id");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Booking</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta charset="utf-8">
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
                    title: 'Updated',
                    text: <?= json_encode($_SESSION['success']) ?>,
                    confirmButtonColor: '#2563eb'
                });
            </script>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Update failed',
                    text: <?= json_encode($_SESSION['error']) ?>,
                    confirmButtonColor: '#2563eb'
                });
            </script>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="card" style="max-width:700px;margin:auto;">

            <h2>Edit Booking</h2>

            <form method="POST">

                <div class="form-group">
                    <label>Employee</label>
                    <select name="employee_id" required>
                        <option value="">Choose employee</option>
                        <?php while ($emp = mysqli_fetch_assoc($employees)): ?>
                            <option value="<?= $emp['employee_id']; ?>" <?= $booking['employee_id'] == $emp['employee_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($emp['employee_no']); ?> - <?= htmlspecialchars($emp['full_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Room Number</label>
                    <input type="text" name="room_number" value="<?= htmlspecialchars($booking['room_number']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Check-In Date</label>
                    <input type="date" name="checkin_date" value="<?= htmlspecialchars($booking['checkin_date']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Check-Out Date</label>
                    <input type="date" name="checkout_date" value="<?= htmlspecialchars($booking['checkout_date']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Remarks</label>
                    <textarea name="remarks"><?= htmlspecialchars($booking['remarks']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="booking_status">
                        <option value="Pending" <?= $booking['booking_status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Checked-In" <?= $booking['booking_status'] == 'Checked-In' ? 'selected' : '' ?>>Checked-In</option>
                        <option value="Checked-Out" <?= $booking['booking_status'] == 'Checked-Out' ? 'selected' : '' ?>>Checked-Out</option>
                    </select>
                </div>

                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button class="btn btn-primary" name="update">Update Booking</button>
                    <a class="btn" href="history.php">Back</a>
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>
