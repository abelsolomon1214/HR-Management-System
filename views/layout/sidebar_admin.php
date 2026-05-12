<?php
// views/layout/sidebar_admin.php
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-layer-group"></i> HR Admin
    </div>
    <ul class="sidebar-nav">
        <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="departments.php" class="<?= basename($_SERVER['PHP_SELF']) == 'departments.php' ? 'active' : '' ?>"><i class="fas fa-building"></i> Departments</a></li>
        <li><a href="employees.php" class="<?= basename($_SERVER['PHP_SELF']) == 'employees.php' ? 'active' : '' ?>"><i class="fas fa-users"></i> Employees</a></li>
        <li><a href="leaves.php" class="<?= basename($_SERVER['PHP_SELF']) == 'leaves.php' ? 'active' : '' ?>"><i class="fas fa-calendar-check"></i> Leave Requests</a></li>
        <li><a href="payroll.php" class="<?= basename($_SERVER['PHP_SELF']) == 'payroll.php' ? 'active' : '' ?>"><i class="fas fa-file-invoice-dollar"></i> Payroll</a></li>
    </ul>
    <div style="margin-top: auto;">
        <a href="../../src/Controllers/AuthController.php?logout=true" class="btn btn-danger btn-sm" style="width: 100%; text-align: center;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</aside>
