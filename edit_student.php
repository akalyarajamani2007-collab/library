<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    $stmt = $conn->prepare('UPDATE students SET name=?, email=?, phone=? WHERE id=?');
    $stmt->bind_param('sssi', $name, $email, $phone, $id);

    if ($stmt->execute()) {
        setMessage('success', 'Student updated successfully.');
        redirect('manage_students.php');
    } else {
        setMessage('danger', 'Failed to update student.');
    }
}

$stmt = $conn->prepare('SELECT * FROM students WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    redirect('manage_students.php');
}

include '../includes/header.php';
showMessage();
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Edit Student</h4>
        <form method="post">
            <input type="hidden" name="id" value="<?= $student['id'] ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($student['phone']) ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Update Student</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
