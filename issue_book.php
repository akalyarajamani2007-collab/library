<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = (int)($_POST['book_id'] ?? 0);
    $student_id = (int)($_POST['student_id'] ?? 0);
    $return_date = $_POST['return_date'] ?? '';

    $bookStmt = $conn->prepare('SELECT id, available_quantity FROM books WHERE id = ?');
    $bookStmt->bind_param('i', $book_id);
    $bookStmt->execute();
    $book = $bookStmt->get_result()->fetch_assoc();

    if (!$book || $book['available_quantity'] < 1) {
        setMessage('danger', 'Selected book is not available.');
        redirect('issue_book.php');
    }

    $stmt = $conn->prepare('INSERT INTO issued_books (book_id, student_id, issue_date, return_date, status) VALUES (?, ?, CURDATE(), ?, "issued")');
    $stmt->bind_param('iis', $book_id, $student_id, $return_date);

    if ($stmt->execute()) {
        $update = $conn->prepare('UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ?');
        $update->bind_param('i', $book_id);
        $update->execute();
        setMessage('success', 'Book issued successfully.');
        redirect('issue_book.php');
    } else {
        setMessage('danger', 'Failed to issue book.');
    }
}

$booksResult = $conn->query('SELECT id, title FROM books WHERE available_quantity > 0 ORDER BY title');
$studentsResult = $conn->query('SELECT id, name FROM students ORDER BY name');

include '../includes/header.php';
showMessage();
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Issue Book</h4>
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Student</label>
                    <select class="form-select" name="student_id" required>
                        <option value="">Select Student</option>
                        <?php while ($student = $studentsResult->fetch_assoc()): ?>
                            <option value="<?= $student['id'] ?>"><?= htmlspecialchars($student['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Book</label>
                    <select class="form-select" name="book_id" required>
                        <option value="">Select Book</option>
                        <?php while ($book = $booksResult->fetch_assoc()): ?>
                            <option value="<?= $book['id'] ?>"><?= htmlspecialchars($book['title']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Return Date</label>
                    <input type="date" class="form-control" name="return_date" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Issue Book</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
