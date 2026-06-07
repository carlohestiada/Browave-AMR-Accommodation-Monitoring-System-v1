<?php

require_once '../auth/session.php';
require_once '../config/connections.php';

$con = connectionDatabase();

$id = $_GET['id'];

$result = mysqli_query(
    $con,
    "SELECT * FROM employees
     WHERE employee_id='$id'"
);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $result = mysqli_query(
        $con,
        "UPDATE employees SET

        employee_no='".$_POST['employee_no']."',
        full_name='".$_POST['full_name']."',
        nationality='".$_POST['nationality']."',
        department='".$_POST['department']."',
        position='".$_POST['position']."',
        contact_no='".$_POST['contact_no']."',
        status='".$_POST['status']."'

        WHERE employee_id='$id'"
    );

    if ($result) {
        $_SESSION['success'] = "Employee updated successfully!";
    } else {
        $_SESSION['error'] = "Unable to update employee. Please try again.";
    }

    header("Location: edit.php?id=$id");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta charset="utf-8">
    <style>
        .form-actions{display:flex;gap:10px}
    </style>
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

            <h2>Edit Employee</h2>

            <form method="POST">

                <div class="form-group">
                    <input type="text" name="employee_no" value="<?= htmlspecialchars($row['employee_no']); ?>" placeholder="Employee No" required>
                </div>

                <div class="form-group">
                    <input type="text" name="full_name" value="<?= htmlspecialchars($row['full_name']); ?>" placeholder="Full Name" required>
                </div>

                <div class="form-group">
                    <select name="nationality" required>
                        <option value="">Select Nationality</option>
                        <option <?= $row['nationality']=='Chinese' ? 'selected' : '' ?>>Chinese</option>
                        <option <?= $row['nationality']=='Taiwanese' ? 'selected' : '' ?>>Taiwanese</option>
                    </select>
                </div>

                <div class="form-group">
                    <input type="text" name="department" value="<?= htmlspecialchars($row['department']); ?>" placeholder="Department">
                </div>

                <div class="form-group">
                    <input type="text" name="position" value="<?= htmlspecialchars($row['position']); ?>" placeholder="Position">
                </div>

                <div class="form-group">
                    <input type="text" name="contact_no" value="<?= htmlspecialchars($row['contact_no']); ?>" placeholder="Contact Number">
                </div>

                <div class="form-group">
                    <select name="status">
                        <option value="Active" <?= $row['status']=='Active' ? 'selected' : '' ?>>Active</option>
                        <option value="Inactive" <?= $row['status']=='Inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" name="update">Update Employee</button>
                    <a class="btn" href="list.php">Cancel</a>
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>