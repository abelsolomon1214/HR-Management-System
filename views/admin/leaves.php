<?php
// views/admin/leaves.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}
require_once '../../config/database.php';
$pdo = getDBConnection();

// Fetch all leaves with employee details
$query = "
    SELECT l.*, e.first_name, e.last_name, d.name as department_name 
    FROM leaves l 
    JOIN employees e ON l.employee_id = e.id 
    LEFT JOIN departments d ON e.department_id = d.id
    ORDER BY l.applied_on DESC
";
$leaves = $pdo->query($query)->fetchAll();

$msg = '';
if (isset($_SESSION['success_msg'])) {
    $msg = "<div class='badge badge-success' style='margin-bottom: 1rem; display: block; padding: 1rem;'>" . $_SESSION['success_msg'] . "</div>";
    unset($_SESSION['success_msg']);
}
if (isset($_SESSION['error_msg'])) {
    $msg = "<div class='badge badge-danger' style='margin-bottom: 1rem; display: block; padding: 1rem;'>" . $_SESSION['error_msg'] . "</div>";
    unset($_SESSION['error_msg']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Leaves - HR Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../layout/sidebar_admin.php'; ?>
        
        <main class="main-content">
            <header class="topbar">
                <h1>Leave Requests</h1>
            </header>

            <?= $msg ?>

            <div class="card">
                <h2>All Employee Leaves</h2>
                
                <div class="table-responsive" style="margin-top: 1.5rem;">
                    <table>
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Leave Type</th>
                                <th>Duration</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($leaves) > 0): ?>
                                <?php foreach ($leaves as $leave): ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight: 600;"><?= htmlspecialchars($leave['first_name'] . ' ' . $leave['last_name']) ?></div>
                                            <small style="color: var(--text-secondary);"><?= htmlspecialchars($leave['department_name']) ?></small>
                                        </td>
                                        <td><strong><?= htmlspecialchars($leave['leave_type']) ?></strong></td>
                                        <td>
                                            <?= date('M d', strtotime($leave['start_date'])) ?> - <?= date('M d, Y', strtotime($leave['end_date'])) ?>
                                        </td>
                                        <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($leave['reason']) ?>">
                                            <?= htmlspecialchars($leave['reason']) ?>
                                        </td>
                                        <td>
                                            <?php 
                                                if ($leave['status'] == 'Approved') echo "<span class='badge badge-success'>Approved</span>";
                                                elseif ($leave['status'] == 'Rejected') echo "<span class='badge badge-danger'>Rejected</span>";
                                                else echo "<span class='badge badge-warning'>Pending</span>";
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($leave['status'] == 'Pending'): ?>
                                            <form action="../../src/Controllers/LeaveController.php" method="POST" style="display:inline;">
                                                <input type="hidden" name="leave_id" value="<?= $leave['id'] ?>">
                                                <input type="hidden" name="status" value="Approved">
                                                <button type="submit" name="update_leave" class="btn btn-success btn-sm" style="background: var(--success); color: white; border:none; border-radius:4px; cursor:pointer;" title="Approve"><i class="fas fa-check"></i></button>
                                            </form>
                                            <form action="../../src/Controllers/LeaveController.php" method="POST" style="display:inline;">
                                                <input type="hidden" name="leave_id" value="<?= $leave['id'] ?>">
                                                <input type="hidden" name="status" value="Rejected">
                                                <button type="submit" name="update_leave" class="btn btn-danger btn-sm" title="Reject"><i class="fas fa-times"></i></button>
                                            </form>
                                            <?php else: ?>
                                                <span style="color: var(--text-secondary); font-size: 0.8rem;">Actioned</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center;">No leave requests found.</td>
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
