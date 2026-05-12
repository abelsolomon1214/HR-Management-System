<?php
// views/admin/employees.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}
require_once '../../config/database.php';
$pdo = getDBConnection();

// Fetch employees with department names and user emails
$query = "
    SELECT e.*, d.name as department_name, u.email, u.username
    FROM employees e
    JOIN users u ON e.user_id = u.id
    LEFT JOIN departments d ON e.department_id = d.id
    ORDER BY e.id DESC
";
$employees = $pdo->query($query)->fetchAll();

// Fetch departments for the add/edit form
$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();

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
    <title>Manage Employees - HR Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .flex-between { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000; overflow-y: auto; padding: 2rem 0; }
        .modal.active { display: flex; }
        .modal-content { background: #fff; padding: 2rem; border-radius: var(--radius); width: 100%; max-width: 600px; max-height: 90vh; overflow-y: auto; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../layout/sidebar_admin.php'; ?>
        
        <main class="main-content">
            <header class="topbar">
                <h1>Employees</h1>
            </header>

            <?= $msg ?>

            <div class="card">
                <div class="flex-between">
                    <h2>All Employees</h2>
                    <button class="btn btn-primary btn-sm" onclick="openModal('addModal')" style="width: auto;"><i class="fas fa-plus"></i> Add Employee</button>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Position</th>
                                <th>Basic Salary</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($employees) > 0): ?>
                                <?php foreach ($employees as $emp): ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight: 600;"><?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?></div>
                                            <small style="color: var(--text-secondary);"><?= htmlspecialchars($emp['username']) ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($emp['email']) ?></td>
                                        <td><?= htmlspecialchars($emp['department_name'] ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($emp['position'] ?? 'N/A') ?></td>
                                        <td>$<?= number_format($emp['basic_salary'], 2) ?></td>
                                        <td>
                                            <form action="../../src/Controllers/EmployeeController.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete this employee and their user account?');">
                                                <input type="hidden" name="user_id" value="<?= $emp['user_id'] ?>">
                                                <button type="submit" name="delete_employee" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center;">No employees found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Modal -->
    <div class="modal" id="addModal">
        <div class="modal-content">
            <h2>Add New Employee</h2>
            <form action="../../src/Controllers/EmployeeController.php" method="POST" style="margin-top: 1.5rem;">
                
                <h4 style="margin-bottom: 1rem; color: var(--primary-color);">Account Details</h4>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Temporary Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <h4 style="margin: 1.5rem 0 1rem; color: var(--primary-color);">Personal Details</h4>
                <div class="grid-2">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                </div>
                
                <h4 style="margin: 1.5rem 0 1rem; color: var(--primary-color);">Job Details</h4>
                <div class="grid-2">
                    <div class="form-group">
                        <label>Department</label>
                        <select name="department_id" class="form-control" required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Position</label>
                        <input type="text" name="position" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Basic Salary</label>
                        <input type="number" step="0.01" name="basic_salary" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Join Date</label>
                        <input type="date" name="join_date" class="form-control" required>
                    </div>
                </div>

                <div class="flex-between" style="margin-top: 1.5rem; margin-bottom: 0;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')" style="width: 48%;">Cancel</button>
                    <button type="submit" name="add_employee" class="btn btn-primary" style="width: 48%;">Create Employee</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) { document.getElementById(id).classList.add('active'); }
        function closeModal(id) { document.getElementById(id).classList.remove('active'); }
    </script>
</body>
</html>
