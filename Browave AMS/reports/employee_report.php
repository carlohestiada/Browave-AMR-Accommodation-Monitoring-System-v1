<?php

require_once '../auth/session.php';
require_once '../config/connections.php';

$con = connectionDatabase();

$employees = mysqli_query($con, "
    SELECT *
    FROM employees
    ORDER BY full_name ASC
");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Employee Report</title>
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

                <table id="employeeReportTable" width="100%" cellpadding="8" class="display">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Employee No</th>
                            <th>Name</th>
                            <th>Nationality</th>
                            <th>Department</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $i = 1;
                        while ($row = mysqli_fetch_assoc($employees)):
                            $statusClass = 'status-pending';
                            switch (strtolower($row['status'])) {
                                case 'active':
                                    $statusClass = 'status-active';
                                    break;
                                case 'inactive':
                                    $statusClass = 'status-inactive';
                                    break;
                                case 'pending':
                                    $statusClass = 'status-pending';
                                    break;
                                default:
                                    $statusClass = 'status-pending';
                                    break;
                            }
                        ?>

                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['employee_no']) ?></td>
                                <td><?= htmlspecialchars($row['full_name']) ?></td>
                                <td><?= htmlspecialchars($row['nationality']) ?></td>
                                <td><?= htmlspecialchars($row['department']) ?></td>
                                <td><span class="status-pill <?= $statusClass ?>"><?= htmlspecialchars($row['status']) ?></span></td>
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
    $('#employeeReportTable').DataTable({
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
});
</script>

</html>