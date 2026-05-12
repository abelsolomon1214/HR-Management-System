<?php
// src/Controllers/EmployeeController.php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}

$pdo = getDBConnection();

// Add Employee
if (isset($_POST['add_employee'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
    
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $department_id = $_POST['department_id'];
    $position = trim($_POST['position']);
    $basic_salary = $_POST['basic_salary'];
    $join_date = $_POST['join_date'];

    try {
        $pdo->beginTransaction();

        // 1. Create User
        $stmtUser = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'Employee')");
        $stmtUser->execute([$username, $email, $password]);
        $user_id = $pdo->lastInsertId();

        // 2. Create Employee Profile
        $stmtEmp = $pdo->prepare("INSERT INTO employees (user_id, first_name, last_name, department_id, position, basic_salary, join_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmtEmp->execute([$user_id, $first_name, $last_name, $department_id, $position, $basic_salary, $join_date]);

        $pdo->commit();
        $_SESSION['success_msg'] = "Employee account created successfully.";

    } catch (PDOException $e) {
        $pdo->rollBack();
        // Check if duplicate entry error (1062)
        if ($e->errorInfo[1] == 1062) {
            $_SESSION['error_msg'] = "Error: Username or Email already exists.";
        } else {
            $_SESSION['error_msg'] = "Error: Could not create employee. " . $e->getMessage();
        }
    }
    
    header("Location: ../../views/admin/employees.php");
    exit;
}

// Delete Employee (Cascades to User and Leaves)
if (isset($_POST['delete_employee'])) {
    $user_id = $_POST['user_id'];
    if (!empty($user_id)) {
        try {
            // Because of ON DELETE CASCADE, deleting the user will delete the employee record too
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $_SESSION['success_msg'] = "Employee and associated account deleted successfully.";
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = "Error: Could not delete employee.";
        }
    }
    header("Location: ../../views/admin/employees.php");
    exit;
}
