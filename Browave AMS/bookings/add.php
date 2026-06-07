<?php

require_once '../auth/session.php';
require_once '../config/connections.php';

$con = connectionDatabase();

$employees = mysqli_query(
    $con,
    "SELECT * FROM employees
     WHERE status='Active'
     ORDER BY full_name"
);

if (isset($_POST['save'])) {

    $employee_id = $_POST['employee_id'];
    $room_number = $_POST['room_number'];
    $checkin = $_POST['checkin_date'];
    $checkout = $_POST['checkout_date'];
    $remarks = $_POST['remarks'];

    // STEP 1: CHECK CONFLICT
    $check = mysqli_query($con, "
        SELECT *
        FROM bookings
        WHERE room_number = '$room_number'
        AND booking_status != 'Checked-Out'
        AND (
            ('$checkin' <= checkout_date)
            AND
            ('$checkout' >= checkin_date)
        )
    ");

    if (mysqli_num_rows($check) > 0) {

        // CONFLICT FOUND
        $_SESSION['error'] = "Room already booked for selected dates!";
        header("Location: add.php");
        exit();
    }

    // STEP 2: INSERT IF NO CONFLICT
    mysqli_query($con, "
        INSERT INTO bookings
        (
            employee_id,
            room_number,
            checkin_date,
            checkout_date,
            remarks
        )
        VALUES
        (
            '$employee_id',
            '$room_number',
            '$checkin',
            '$checkout',
            '$remarks'
        )
    ");

    $_SESSION['success'] = "Booking created successfully!";
    header("Location: history.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Booking</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta charset="utf-8">
</head>

<body>

    <div class="layout">

        <?php include '../includes/sidebar.php'; ?>
        <?php include '../includes/header.php'; ?>

        <div class="content">

            <div class="card" style="max-width:700px;margin:auto;">

                <h2>New Booking</h2>

                <?php if (isset($_SESSION['error'])): ?>
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Booking failed',
                            text: <?= json_encode($_SESSION['error']) ?>,
                            confirmButtonColor: '#2563eb'
                        });
                    </script>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Booking saved',
                            text: <?= json_encode($_SESSION['success']) ?>,
                            confirmButtonColor: '#2563eb'
                        });
                    </script>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <form method="POST">

                    <div class="form-group">
                        <label>Employee</label>
                        <select name="employee_id" required>
                            <option value="">Choose employee</option>
                            <?php while ($emp = mysqli_fetch_assoc($employees)): ?>
                                <option value="<?= $emp['employee_id']; ?>">
                                    <?= htmlspecialchars($emp['employee_no']); ?> - <?= htmlspecialchars($emp['full_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Room Number</label>
                        <input type="text" name="room_number" required>
                    </div>

                    <div class="form-group">
                        <label>Check-In Date</label>
                        <input type="date" name="checkin_date" required>
                    </div>

                    <div class="form-group">
                        <label>Check-Out Date</label>
                        <input type="date" name="checkout_date" required>
                    </div>

                    <div class="form-group">
                        <label>Remarks</label>
                        <textarea name="remarks"></textarea>
                    </div>

                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <button class="btn btn-primary" name="save">Save Booking</button>
                        <a class="btn" href="history.php">Back</a>
                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>