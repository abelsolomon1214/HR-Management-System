<?php
// src/Controllers/PayrollController.php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}

$pdo = getDBConnection();

// Generate Payroll
if (isset($_POST['generate_payroll'])) {
    $month = $_POST['month'];
    $year = $_POST['year'];
    $employee_id = $_POST['employee_id'];
    $basic_salary = $_POST['basic_salary'];
    $allowances = $_POST['allowances'];
    $deductions = $_POST['deductions'];
    
    // Calculate Net Salary
    $net_salary = $basic_salary + $allowances - $deductions;

    if (!empty($employee_id)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO payrolls (employee_id, month, year, basic_salary, allowances, deductions, net_salary) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$employee_id, $month, $year, $basic_salary, $allowances, $deductions, $net_salary]);
            $_SESSION['success_msg'] = "Payslip generated successfully.";
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = "Error: Could not generate payslip. " . $e->getMessage();
        }
    } else {
        $_SESSION['error_msg'] = "Please select an employee.";
    }
    
    header("Location: ../../views/admin/payroll.php?month=$month&year=$year");
    exit;
}
