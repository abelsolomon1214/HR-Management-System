<?php
// views/admin/dashboard.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}
require_once '../../config/database.php';
$pdo = getDBConnection();

// Fetch some basic stats
$empCount = $pdo->query("SELECT COUNT(*) FROM employees")->fetchColumn();
$deptCount = $pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();
$leaveCount = $pdo->query("SELECT COUNT(*) FROM leaves WHERE status = 'Pending'")->fetchColumn();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - HR Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../layout/sidebar_admin.php'; ?>
        
        <main class="main-content">
            <header class="topbar">
                <h1>Admin Dashboard</h1>
                <div class="user-menu">
                    <div class="user-info">
                        <div class="name"><?= htmlspecialchars($_SESSION['username']) ?></div>
                        <div class="role">Administrator</div>
                    </div>
                </div>
            </header>

            <div class="grid-cards">
                <div class="stat-card">
                    <i class="fas fa-users stat-icon"></i>
                    <div class="stat-details">
                        <h3>Total Employees</h3>
                        <div class="value"><?= $empCount ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-building stat-icon"></i>
                    <div class="stat-details">
                        <h3>Departments</h3>
                        <div class="value"><?= $deptCount ?></div>
                    </div>
                </div>
                <div class="stat-card" style="border-left-color: var(--warning);">
                    <i class="fas fa-clock stat-icon" style="color: var(--warning);"></i>
                    <div class="stat-details">
                        <h3>Pending Leaves</h3>
                        <div class="value"><?= $leaveCount ?></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2>Welcome to HR Admin Portal</h2>
                <p style="color: var(--text-secondary); margin-top: 1rem;">Use the sidebar navigation to manage departments, employees, leave requests, and payroll.</p>
            </div>
        </main>
    </div>
</body>
</html>
