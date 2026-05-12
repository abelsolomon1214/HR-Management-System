<?php
// views/employee/apply_leave.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Employee') {
    header("Location: ../../index.php");
    exit;
}
require_once '../../config/database.php';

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
    <title>Apply for Leave - HR Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../layout/sidebar_employee.php'; ?>
        
        <main class="main-content">
            <header class="topbar">
                <h1>Apply for Leave</h1>
            </header>

            <?= $msg ?>

            <div class="card" style="max-width: 600px;">
                <h2>Leave Application Form</h2>
                <form action="../../src/Controllers/LeaveController.php" method="POST" style="margin-top: 1.5rem;">
                    <div class="form-group">
                        <label>Leave Type</label>
                        <select name="leave_type" class="form-control" required>
                            <option value="">Select Leave Type</option>
                            <option value="Sick">Sick Leave</option>
                            <option value="Vacation">Vacation</option>
                            <option value="Personal">Personal Leave</option>
                        </select>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Reason</label>
                        <textarea name="reason" class="form-control" rows="4" required></textarea>
                    </div>

                    <button type="submit" name="apply_leave" class="btn btn-primary">Submit Application</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
