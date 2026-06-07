<?php

require_once '../auth/session.php';
require_once '../config/connections.php';

$con = connectionDatabase();

if(isset($_POST['save'])){

    $employee_no = $_POST['employee_no'];
    $full_name = $_POST['full_name'];
    $nationality = $_POST['nationality'];
    $department = $_POST['department'];
    $position = $_POST['position'];
    $contact_no = $_POST['contact_no'];

    $result = mysqli_query(
        $con,
        "INSERT INTO employees
        (
            employee_no,
            full_name,
            nationality,
            department,
            position,
            contact_no
        )
        VALUES
        (
            '$employee_no',
            '$full_name',
            '$nationality',
            '$department',
            '$position',
            '$contact_no'
        )"
    );

    if ($result) {
        $_SESSION['success'] = "Employee added successfully!";
        header("Location: list.php");
        exit();
    } else {
        $_SESSION['error'] = "Unable to add employee: " . mysqli_error($con);
        header("Location: add.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta charset="utf-8">
</head>

<body>

<div class="layout">

    <?php include '../includes/sidebar.php'; ?>
    <?php include '../includes/header.php'; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Saved',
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
                title: 'Save failed',
                text: <?= json_encode($_SESSION['error']) ?>,
                confirmButtonColor: '#2563eb'
            });
        </script>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="content">

        <div class="card" style="max-width:700px;margin:auto;">

            <h2>Add Employee</h2>

            <form method="POST">

                <div class="form-group">
                    <input type="text" name="employee_no" placeholder="Employee No" required>
                </div>

                <div class="form-group">
                    <input type="text" name="full_name" placeholder="Full Name" required>
                </div>

                <div class="form-group">
                    <select name="nationality" required>
                        <option value="">Select Nationality</option>
                        <option>Chinese</option>
                        <option>Taiwanese</option>
                    </select>
                </div>

                <div class="form-group">
                    <input type="text" name="department" placeholder="Department">
                </div>

                <div class="form-group">
                    <input type="text" name="position" placeholder="Position">
                </div>

                <div class="form-group">
                    <input type="text" name="contact_no" placeholder="Contact Number">
                </div>

                <div style="display:flex;gap:10px">
                    <button class="btn btn-primary" name="save">Save Employee</button>
                    <a class="btn" href="list.php">Back</a>
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>