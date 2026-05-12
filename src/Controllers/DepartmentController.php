<?php
// src/Controllers/DepartmentController.php
session_start();
require_once '../../config/database.php';

// Ensure user is Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}

$pdo = getDBConnection();

// Add Department
if (isset($_POST['add_department'])) {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO departments (name) VALUES (?)");
            $stmt->execute([$name]);
            $_SESSION['success_msg'] = "Department added successfully.";
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = "Error: Could not add department.";
        }
    } else {
        $_SESSION['error_msg'] = "Department name cannot be empty.";
    }
    header("Location: ../../views/admin/departments.php");
    exit;
}

// Edit Department
if (isset($_POST['edit_department'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    if (!empty($name) && !empty($id)) {
        try {
            $stmt = $pdo->prepare("UPDATE departments SET name = ? WHERE id = ?");
            $stmt->execute([$name, $id]);
            $_SESSION['success_msg'] = "Department updated successfully.";
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = "Error: Could not update department.";
        }
    }
    header("Location: ../../views/admin/departments.php");
    exit;
}

// Delete Department
if (isset($_POST['delete_department'])) {
    $id = $_POST['id'];
    if (!empty($id)) {
        try {
            $stmt = $pdo->prepare("DELETE FROM departments WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['success_msg'] = "Department deleted successfully.";
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = "Error: Department might be in use.";
        }
    }
    header("Location: ../../views/admin/departments.php");
    exit;
}
