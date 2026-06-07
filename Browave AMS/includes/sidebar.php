<?php

$current_page = basename($_SERVER['PHP_SELF']);
$current_folder = basename(dirname($_SERVER['PHP_SELF']));

$projectPath = str_replace('\\', '/', dirname(__DIR__));
$docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
$baseUrl = str_replace($docRoot, '', $projectPath);
$baseUrl = rtrim($baseUrl, '/');
if ($baseUrl === '') {
    $baseUrl = '';
}
?>

<div class="sidebar">

    <div class="logo">
        <h2>Browave AMS</h2>
        <small class="subtitle">Accommodation Monitoring System</small>
    </div>

    <ul>

        <li class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <a href="<?= $baseUrl ?>/dashboard.php">
                <span class="nav-icon" aria-hidden="true">
                    <!-- Home icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9.75L12 4l9 5.75V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1V9.75z" />
                    </svg>
                </span>
                <span class="nav-label">Dashboard</span>
            </a>
        </li>

        <li class="<?= ($current_folder == 'employees') ? 'active' : '' ?>">
            <a href="<?= $baseUrl ?>/employees/list.php">
                <span class="nav-icon" aria-hidden="true">
                    <!-- Users icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-1a4 4 0 00-4-4h-1M9 20H4v-1a4 4 0 014-4h1m0-4a4 4 0 11-8 0 4 4 0 018 0zm8 0a4 4 0 10-8 0 4 4 0 008 0z" />
                    </svg>
                </span>
                <span class="nav-label">Employees</span>
            </a>
        </li>

        <li class="<?= ($current_folder == 'bookings') ? 'active' : '' ?>">
            <a href="<?= $baseUrl ?>/bookings/history.php">
                <span class="nav-icon" aria-hidden="true">
                    <!-- Calendar icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </span>
                <span class="nav-label">Bookings</span>
            </a>
        </li>

        <?php
        $reportsPages = ['employee_report.php','booking_report.php','occupancy_report.php','menu.php'];
        $isReportsActive = in_array($current_page, $reportsPages) || ($current_folder == 'reports');
        ?>
        <details class="sidebar-dropdown" <?= $isReportsActive ? 'open' : '' ?> >
            <summary class="<?= $isReportsActive ? 'active' : '' ?>">
                <span class="nav-label">Reports</span>
            </summary>
            <ul>
                <li class="<?= ($current_page == 'employee_report.php') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/reports/employee_report.php">
                        <span class="nav-label">Employee Report</span>
                    </a>
                </li>
                <li class="<?= ($current_page == 'booking_report.php') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/reports/booking_report.php">
                        <span class="nav-label">Booking Report</span>
                    </a>
                </li>
                <li class="<?= ($current_page == 'occupancy_report.php') ? 'active' : '' ?>">
                    <a href="<?= $baseUrl ?>/reports/occupancy_report.php">
                        <span class="nav-label">Occupancy Report</span>
                    </a>
                </li>
            </ul>
        </details>

        <li>
            <a href="<?= $baseUrl ?>/auth/logout.php" class="logout-link">
                <span class="nav-icon" aria-hidden="true">
                    <!-- Logout icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
                    </svg>
                </span>
                <span class="nav-label">Logout</span>
            </a>
        </li>

    </ul>

</div>