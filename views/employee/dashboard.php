<?php
// views/employee/dashboard.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Employee') {
    header("Location: ../../index.php");
    exit;
}
require_once '../../config/database.php';
$pdo = getDBConnection();

// Fetch employee details
$stmt = $pdo->prepare("SELECT e.*, d.name as department_name FROM employees e LEFT JOIN departments d ON e.department_id = d.id WHERE e.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$employee = $stmt->fetch();

if (!$employee) {
    $emp_id = null;
    $leaveCount = 0;
} else {
    $emp_id = $employee['id'];
    $leaveCount = $pdo->query("SELECT COUNT(*) FROM leaves WHERE employee_id = $emp_id")->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - HR Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../layout/sidebar_employee.php'; ?>
        
        <main class="main-content">
            <header class="topbar">
                <h1>Employee Dashboard</h1>
                <div class="user-menu">
                    <div class="user-info">
                        <div class="name"><?= htmlspecialchars($_SESSION['username']) ?></div>
                        <div class="role">Employee</div>
                    </div>
                </div>
            </header>

            <?php if (!$employee): ?>
                <div class="card" style="border-left: 4px solid var(--warning);">
                    <h3 style="color: var(--warning);"><i class="fas fa-exclamation-triangle"></i> Profile Incomplete</h3>
                    <p>Your employee profile has not been fully set up by the Administrator yet.</p>
                </div>
            <?php else: ?>
                <div class="grid-cards">
                    <div class="stat-card">
                        <i class="fas fa-id-badge stat-icon"></i>
                        <div class="stat-details">
                            <h3>Position</h3>
                            <div class="value" style="font-size: 1.2rem;"><?= htmlspecialchars($employee['position'] ?? 'N/A') ?></div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-building stat-icon"></i>
                        <div class="stat-details">
                            <h3>Department</h3>
                            <div class="value" style="font-size: 1.2rem;"><?= htmlspecialchars($employee['department_name'] ?? 'N/A') ?></div>
                        </div>
                    </div>
                    <div class="stat-card" style="border-left-color: var(--success);">
                        <i class="fas fa-calendar-check stat-icon" style="color: var(--success);"></i>
                        <div class="stat-details">
                            <h3>Total Leaves Taken</h3>
                            <div class="value"><?= $leaveCount ?></div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2>Welcome, <?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?>!</h2>
                    <p style="color: var(--text-secondary); margin-top: 1rem;">From here you can view your profile details, apply for leave, and access your monthly payslips.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
