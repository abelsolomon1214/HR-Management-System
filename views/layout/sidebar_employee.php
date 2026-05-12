<?php
// views/layout/sidebar_employee.php
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-user-circle"></i> Employee
    </div>
    <ul class="sidebar-nav">
        <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="apply_leave.php" class="<?= basename($_SERVER['PHP_SELF']) == 'apply_leave.php' ? 'active' : '' ?>"><i class="fas fa-calendar-plus"></i> Apply Leave</a></li>
        <li><a href="my_leaves.php" class="<?= basename($_SERVER['PHP_SELF']) == 'my_leaves.php' ? 'active' : '' ?>"><i class="fas fa-calendar-alt"></i> My Leaves</a></li>
        <li><a href="payslips.php" class="<?= basename($_SERVER['PHP_SELF']) == 'payslips.php' ? 'active' : '' ?>"><i class="fas fa-file-invoice-dollar"></i> My Payslips</a></li>
    </ul>
    <div style="margin-top: auto;">
        <a href="../../src/Controllers/AuthController.php?logout=true" class="btn btn-danger btn-sm" style="width: 100%; text-align: center;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</aside>
