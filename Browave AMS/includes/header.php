<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$fullname = isset($_SESSION['fullname']) ? htmlspecialchars($_SESSION['fullname']) : 'User';

$pageTitle = $pageTitle ?? '';
$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF']);
$currentFolder = $currentFolder ?? basename(dirname($_SERVER['PHP_SELF']));
if (empty($pageTitle)) {
    $pageTitles = [
        'dashboard.php' => 'Dashboard',
        'list.php' => 'Employees',
        'add.php' => 'Add',
        'edit.php' => 'Edit',
        'history.php' => 'Bookings',
        'booking_report.php' => 'Booking Report',
        'employee_report.php' => 'Employee Report',
        'occupancy_report.php' => 'Occupancy Report',
        'menu.php' => 'Reports',
    ];

    $pageTitle = $pageTitles[$currentPage] ?? ucfirst($currentFolder);
    if ($pageTitle === 'Add' || $pageTitle === 'Edit') {
        $pageTitle = ucfirst($pageTitle) . ' ' . ($currentFolder ? ucfirst($currentFolder) : 'Record');
    }
}

$moduleName = '';
if (!empty($currentFolder) && $currentFolder !== '.' && $currentFolder !== 'HRAMS') {
    if ($currentFolder === 'reports') {
        $reportModules = [
            'employee_report.php' => 'Employee',
            'booking_report.php' => 'Booking',
            'occupancy_report.php' => 'Occupancy',
            'menu.php' => 'Reports',
        ];
        $moduleName = $reportModules[$currentPage] ?? 'reports';
    } else {
        $moduleName = ucfirst($currentFolder);
    }
}
?>

<div class="top-header">
    <div class="top-header-left">
        <button type="button" class="sidebar-toggle" aria-label="Toggle sidebar" aria-expanded="true">
            <!-- Menu icon -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="24" height="24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <div class="top-header-brand">
            <h2><?= htmlspecialchars($pageTitle) ?></h2>
            <?php if (!empty($moduleName) && strtolower($moduleName) !== strtolower($pageTitle)): ?>
                <span class="top-header-subtitle">(<?= htmlspecialchars($moduleName) ?> Module)</span>
            <?php endif; ?>
        </div>
    </div>
    <div class="top-header-right">
        <span>Welcome, <strong><?= $fullname ?></strong></span>
    </div>
</div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.querySelector('.sidebar-toggle');
            if (!toggle) return;

            const body = document.body;
            const STORAGE_KEY = 'hramsSidebarHidden';

            function updateHiddenState(hidden) {
                if (hidden) {
                    body.classList.add('sidebar-hidden');
                } else {
                    body.classList.remove('sidebar-hidden');
                }
            }

            const savedState = localStorage.getItem(STORAGE_KEY);
            if (savedState === 'true') {
                updateHiddenState(true);
                toggle.setAttribute('aria-expanded', 'false');
            } else {
                toggle.setAttribute('aria-expanded', 'true');
            }

            toggle.addEventListener('click', function () {
                const hidden = !body.classList.contains('sidebar-hidden');
                updateHiddenState(hidden);
                toggle.setAttribute('aria-expanded', hidden ? 'false' : 'true');
                localStorage.setItem(STORAGE_KEY, hidden ? 'true' : 'false');
            });
        });
    </script>
