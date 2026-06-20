<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    $stmt = $conn->prepare('INSERT INTO students (name, email, phone) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $name, $email, $phone);

    if ($stmt->execute()) {
        setMessage('success', 'Student added successfully.');
        redirect('manage_students.php');
    } else {
        setMessage('danger', 'Failed to add student.');
    }
}

include '../includes/header.php';
showMessage();
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Add Student</h4>
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" class="form-control" name="phone" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Save Student</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
