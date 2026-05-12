<?php
// views/admin/departments.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}
require_once '../../config/database.php';
$pdo = getDBConnection();

// Fetch departments
$departments = $pdo->query("SELECT * FROM departments ORDER BY created_at DESC")->fetchAll();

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
    <title>Manage Departments - HR Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .flex-between { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000; }
        .modal.active { display: flex; }
        .modal-content { background: #fff; padding: 2rem; border-radius: var(--radius); width: 100%; max-width: 400px; }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <?php include '../layout/sidebar_admin.php'; ?>
        
        <main class="main-content">
            <header class="topbar">
                <h1>Departments</h1>
            </header>

            <?= $msg ?>

            <div class="card">
                <div class="flex-between">
                    <h2>All Departments</h2>
                    <button class="btn btn-primary btn-sm" onclick="openModal('addModal')" style="width: auto;"><i class="fas fa-plus"></i> Add Department</button>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Department Name</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($departments) > 0): ?>
                                <?php foreach ($departments as $dept): ?>
                                    <tr>
                                        <td><?= $dept['id'] ?></td>
                                        <td><?= htmlspecialchars($dept['name']) ?></td>
                                        <td><?= date('M d, Y', strtotime($dept['created_at'])) ?></td>
                                        <td>
                                            <button onclick="editDept(<?= $dept['id'] ?>, '<?= htmlspecialchars(addslashes($dept['name'])) ?>')" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></button>
                                            <form action="../../src/Controllers/DepartmentController.php" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this department?');">
                                                <input type="hidden" name="id" value="<?= $dept['id'] ?>">
                                                <button type="submit" name="delete_department" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center;">No departments found.</td>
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
            <h2>Add Department</h2>
            <form action="../../src/Controllers/DepartmentController.php" method="POST" style="margin-top: 1.5rem;">
                <div class="form-group">
                    <label>Department Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="flex-between" style="margin-bottom: 0;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')" style="width: 48%;">Cancel</button>
                    <button type="submit" name="add_department" class="btn btn-primary" style="width: 48%;">Add</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <h2>Edit Department</h2>
            <form action="../../src/Controllers/DepartmentController.php" method="POST" style="margin-top: 1.5rem;">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label>Department Name</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>
                <div class="flex-between" style="margin-bottom: 0;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')" style="width: 48%;">Cancel</button>
                    <button type="submit" name="edit_department" class="btn btn-primary" style="width: 48%;">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) { document.getElementById(id).classList.add('active'); }
        function closeModal(id) { document.getElementById(id).classList.remove('active'); }
        function editDept(id, name) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            openModal('editModal');
        }
    </script>
</body>
</html>
