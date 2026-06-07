<?php
require_once '../auth/session.php';
require_once '../config/connections.php';

$con = connectionDatabase();

$result = mysqli_query(
    $con,
    "SELECT * FROM employees ORDER BY full_name ASC"
);

$count = 1;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <meta charset="utf-8">
</head>
<body>

<div class="layout">

    <?php include '../includes/sidebar.php'; ?>
    <?php include '../includes/header.php'; ?>

    <div class="content">

        <?php if (isset($_SESSION['success'])):
            $successMsg = $_SESSION['success'];
            $lower = strtolower($successMsg);
            if (strpos($lower, 'delete') !== false) {
                $successTitle = 'Deleted';
            } elseif (strpos($lower, 'add') !== false || strpos($lower, 'save') !== false || strpos($lower, 'added') !== false) {
                $successTitle = 'Saved';
            } elseif (strpos($lower, 'update') !== false || strpos($lower, 'updated') !== false) {
                $successTitle = 'Updated';
            } else {
                $successTitle = 'Success';
            }
        ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: <?= json_encode($successTitle) ?>,
                    text: <?= json_encode($successMsg) ?>,
                    confirmButtonColor: '#2563eb'
                });
            </script>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Delete failed',
                    text: <?= json_encode($_SESSION['error']) ?>,
                    confirmButtonColor: '#2563eb'
                });
            </script>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div style="display:flex;justify-content:space-between;align-items:center;">
            <a href="add.php" class="btn btn-primary">
                Add Employee
            </a>

        </div>

        <br>

        <div class="card">

            <table id="employeesTable" width="100%" cellpadding="10" class="display">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Employee No</th>
                        <th>Name</th>
                        <th>Nationality</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>

                    <tr>

                        <td><?= $count++; ?></td>

                        <td><?= htmlspecialchars($row['employee_no']); ?></td>

                        <td><?= htmlspecialchars($row['full_name']); ?></td>

                        <td><?= htmlspecialchars($row['nationality']); ?></td>

                        <td><?= htmlspecialchars($row['department']); ?></td>

                        <td>
                            <span class="status-pill <?= strtolower($row['status']) == 'active' ? 'status-active' : 'status-inactive' ?>">
                                <?= htmlspecialchars($row['status']); ?>
                            </span>
                        </td>

                        <td>

                            <a class="btn" href="edit.php?id=<?= $row['employee_id']; ?>">
                                Edit
                            </a>

                            <form class="delete-employee-form" action="delete.php" method="POST" style="display:inline-block;margin-left:8px;">
                                <input type="hidden" name="id" value="<?= $row['employee_id']; ?>">
                                <button class="btn btn-danger" type="submit">
                                    Delete
                                </button>
                            </form>

                        </td>

                    </tr>

                    <?php endwhile; ?>
                </tbody>

            </table>

        </div>

    </div>

</div>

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
    // Initialize DataTables
    $('#employeesTable').DataTable({
        pageLength: 10,
        language: {
            lengthMenu: "Show _MENU_ entries",
            search: "Search:",
            info: "Showing _START_ to _END_ of _TOTAL_ employees",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        }
    });

    // Delete form handler
    $(document).on('submit', '.delete-employee-form', function(e) {
        e.preventDefault();
        const form = this;
        
        Swal.fire({
            title: 'Delete employee?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>

</body>
</html>