<?php
// views/employee/payslips.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Employee') {
    header("Location: ../../index.php");
    exit;
}
require_once '../../config/database.php';
$pdo = getDBConnection();

// Get employee_id
$stmt = $pdo->prepare("SELECT id FROM employees WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$emp = $stmt->fetch();

$payrolls = [];
if ($emp) {
    $stmt = $pdo->prepare("SELECT * FROM payrolls WHERE employee_id = ? ORDER BY year DESC, FIELD(month, 'December', 'November', 'October', 'September', 'August', 'July', 'June', 'May', 'April', 'March', 'February', 'January')");
    $stmt->execute([$emp['id']]);
    $payrolls = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Payslips - HR Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../layout/sidebar_employee.php'; ?>
        
        <main class="main-content">
            <header class="topbar">
                <h1>My Payslips</h1>
            </header>

            <div class="card">
                <h2>Salary History</h2>
                
                <div class="table-responsive" style="margin-top: 1.5rem;">
                    <table>
                        <thead>
                            <tr>
                                <th>Period</th>
                                <th>Basic Salary</th>
                                <th>Allowances</th>
                                <th>Deductions</th>
                                <th>Net Salary</th>
                                <th>Generated On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($payrolls) > 0): ?>
                                <?php foreach ($payrolls as $p): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($p['month'] . ' ' . $p['year']) ?></strong></td>
                                        <td>$<?= number_format($p['basic_salary'], 2) ?></td>
                                        <td style="color: var(--success);">+$<?= number_format($p['allowances'], 2) ?></td>
                                        <td style="color: var(--danger);">-$<?= number_format($p['deductions'], 2) ?></td>
                                        <td style="font-weight: 700;">$<?= number_format($p['net_salary'], 2) ?></td>
                                        <td><?= date('M d, Y', strtotime($p['generated_on'])) ?></td>
                                        <td>
                                            <button class="btn btn-secondary btn-sm" onclick="alert('PDF Generation coming soon!')"><i class="fas fa-download"></i> PDF</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center;">No payslips available.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
