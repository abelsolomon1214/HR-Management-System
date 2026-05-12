<?php
// views/admin/payroll.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}
require_once '../../config/database.php';
$pdo = getDBConnection();

$selected_month = isset($_GET['month']) ? $_GET['month'] : date('F');
$selected_year = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Fetch payrolls for selected month/year
$query = "
    SELECT p.*, e.first_name, e.last_name, e.position 
    FROM payrolls p 
    JOIN employees e ON p.employee_id = e.id 
    WHERE p.month = ? AND p.year = ?
    ORDER BY p.generated_on DESC
";
$stmt = $pdo->prepare($query);
$stmt->execute([$selected_month, $selected_year]);
$payrolls = $stmt->fetchAll();

// Fetch employees who don't have payroll for selected month/year
$stmtEmp = $pdo->prepare("
    SELECT e.id, e.first_name, e.last_name, e.basic_salary 
    FROM employees e 
    WHERE e.id NOT IN (
        SELECT employee_id FROM payrolls WHERE month = ? AND year = ?
    )
");
$stmtEmp->execute([$selected_month, $selected_year]);
$unpaid_employees = $stmtEmp->fetchAll();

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
    <title>Payroll Management - HR Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .flex-between { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000; overflow-y: auto; padding: 2rem 0;}
        .modal.active { display: flex; }
        .modal-content { background: #fff; padding: 2rem; border-radius: var(--radius); width: 100%; max-width: 500px; }
        .filter-form { display: flex; gap: 1rem; align-items: flex-end; margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../layout/sidebar_admin.php'; ?>
        
        <main class="main-content">
            <header class="topbar">
                <h1>Payroll Management</h1>
            </header>

            <?= $msg ?>

            <div class="card">
                <form class="filter-form" method="GET" action="">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Month</label>
                        <select name="month" class="form-control" onchange="this.form.submit()">
                            <?php 
                            $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                            foreach($months as $m) {
                                $sel = $m == $selected_month ? 'selected' : '';
                                echo "<option value='$m' $sel>$m</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Year</label>
                        <input type="number" name="year" class="form-control" value="<?= $selected_year ?>" onchange="this.form.submit()">
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="flex-between">
                    <h2>Payslips for <?= htmlspecialchars($selected_month . ' ' . $selected_year) ?></h2>
                    <button class="btn btn-primary btn-sm" onclick="openModal('addModal')" style="width: auto;"><i class="fas fa-plus"></i> Generate Payslip</button>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Basic Salary</th>
                                <th>Allowances</th>
                                <th>Deductions</th>
                                <th>Net Salary</th>
                                <th>Generated On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($payrolls) > 0): ?>
                                <?php foreach ($payrolls as $p): ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight: 600;"><?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?></div>
                                            <small style="color: var(--text-secondary);"><?= htmlspecialchars($p['position']) ?></small>
                                        </td>
                                        <td>$<?= number_format($p['basic_salary'], 2) ?></td>
                                        <td style="color: var(--success);">+$<?= number_format($p['allowances'], 2) ?></td>
                                        <td style="color: var(--danger);">-$<?= number_format($p['deductions'], 2) ?></td>
                                        <td style="font-weight: 700;">$<?= number_format($p['net_salary'], 2) ?></td>
                                        <td><?= date('M d, Y', strtotime($p['generated_on'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center;">No payslips generated for this month.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Generate Payslip Modal -->
    <div class="modal" id="addModal">
        <div class="modal-content">
            <h2>Generate Payslip</h2>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">For <?= htmlspecialchars($selected_month . ' ' . $selected_year) ?></p>
            
            <form action="../../src/Controllers/PayrollController.php" method="POST">
                <input type="hidden" name="month" value="<?= htmlspecialchars($selected_month) ?>">
                <input type="hidden" name="year" value="<?= htmlspecialchars($selected_year) ?>">
                
                <div class="form-group">
                    <label>Select Employee</label>
                    <select name="employee_id" id="employee_select" class="form-control" required onchange="updateBasicSalary()">
                        <option value="">-- Select Employee --</option>
                        <?php foreach ($unpaid_employees as $emp): ?>
                            <option value="<?= $emp['id'] ?>" data-salary="<?= $emp['basic_salary'] ?>">
                                <?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?> (Basic: $<?= number_format($emp['basic_salary'], 2) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Basic Salary (Auto-filled from profile)</label>
                    <input type="number" step="0.01" name="basic_salary" id="basic_salary" class="form-control" required readonly>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Allowances (+)</label>
                        <input type="number" step="0.01" name="allowances" class="form-control" value="0.00" required>
                    </div>
                    <div class="form-group">
                        <label>Deductions (-)</label>
                        <input type="number" step="0.01" name="deductions" class="form-control" value="0.00" required>
                    </div>
                </div>

                <div class="flex-between" style="margin-top: 1.5rem; margin-bottom: 0;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')" style="width: 48%;">Cancel</button>
                    <button type="submit" name="generate_payroll" class="btn btn-primary" style="width: 48%;">Generate</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) { document.getElementById(id).classList.add('active'); }
        function closeModal(id) { document.getElementById(id).classList.remove('active'); }
        
        function updateBasicSalary() {
            var select = document.getElementById('employee_select');
            var salary = select.options[select.selectedIndex].getAttribute('data-salary');
            document.getElementById('basic_salary').value = salary || '';
        }
    </script>
</body>
</html>
