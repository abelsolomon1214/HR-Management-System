<?php
// src/Controllers/LeaveController.php
session_start();
require_once '../../config/database.php';

$pdo = getDBConnection();

// Employee applies for leave
if (isset($_POST['apply_leave']) && isset($_SESSION['user_id']) && $_SESSION['role'] === 'Employee') {
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = trim($_POST['reason']);

    // Get employee id
    $stmt = $pdo->prepare("SELECT id FROM employees WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $emp = $stmt->fetch();

    if ($emp) {
        if ($start_date <= $end_date) {
            try {
                $stmt = $pdo->prepare("INSERT INTO leaves (employee_id, leave_type, start_date, end_date, reason) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$emp['id'], $leave_type, $start_date, $end_date, $reason]);
                $_SESSION['success_msg'] = "Leave application submitted successfully.";
            } catch (PDOException $e) {
                $_SESSION['error_msg'] = "Error: Could not submit application. " . $e->getMessage();
            }
        } else {
            $_SESSION['error_msg'] = "End date must be after start date.";
        }
    } else {
        $_SESSION['error_msg'] = "Profile incomplete. Cannot apply for leave.";
    }

    header("Location: ../../views/employee/apply_leave.php");
    exit;
}

// Admin updates leave status
if (isset($_POST['update_leave']) && isset($_SESSION['user_id']) && $_SESSION['role'] === 'Admin') {
    $leave_id = $_POST['leave_id'];
    $status = $_POST['status']; // 'Approved' or 'Rejected'

    if (in_array($status, ['Approved', 'Rejected'])) {
        try {
            $stmt = $pdo->prepare("UPDATE leaves SET status = ? WHERE id = ?");
            $stmt->execute([$status, $leave_id]);
            $_SESSION['success_msg'] = "Leave status updated to " . $status . ".";
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = "Error updating leave status.";
        }
    }
    
    header("Location: ../../views/admin/leaves.php");
    exit;
}
