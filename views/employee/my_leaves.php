<?php
// views/employee/my_leaves.php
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

$leaves = [];
if ($emp) {
    $stmt = $pdo->prepare("SELECT * FROM leaves WHERE employee_id = ? ORDER BY applied_on DESC");
    $stmt->execute([$emp['id']]);
    $leaves = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Leaves - HR Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../layout/sidebar_employee.php'; ?>
        
        <main class="main-content">
            <header class="topbar">
                <h1>My Leaves</h1>
            </header>

            <div class="card">
                <h2>Leave History</h2>
                
                <div class="table-responsive" style="margin-top: 1.5rem;">
                    <table>
                        <thead>
                            <tr>
                                <th>Leave Type</th>
                                <th>Duration</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Applied On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($leaves) > 0): ?>
                                <?php foreach ($leaves as $leave): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($leave['leave_type']) ?></strong></td>
                                        <td>
                                            <?= date('M d, Y', strtotime($leave['start_date'])) ?> to <br>
                                            <?= date('M d, Y', strtotime($leave['end_date'])) ?>
                                        </td>
                                        <td><?= htmlspecialchars($leave['reason']) ?></td>
                                        <td>
                                            <?php 
                                                if ($leave['status'] == 'Approved') echo "<span class='badge badge-success'>Approved</span>";
                                                elseif ($leave['status'] == 'Rejected') echo "<span class='badge badge-danger'>Rejected</span>";
                                                else echo "<span class='badge badge-warning'>Pending</span>";
                                            ?>
                                        </td>
                                        <td><?= date('M d, Y', strtotime($leave['applied_on'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">You have not applied for any leaves.</td>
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
