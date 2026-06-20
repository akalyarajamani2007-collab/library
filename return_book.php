<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $issue_id = (int)($_POST['issue_id'] ?? 0);

    $stmt = $conn->prepare('SELECT book_id FROM issued_books WHERE id = ? AND status = "issued"');
    $stmt->bind_param('i', $issue_id);
    $stmt->execute();
    $issue = $stmt->get_result()->fetch_assoc();

    if ($issue) {
        $updateIssue = $conn->prepare('UPDATE issued_books SET status = "returned", return_date = CURDATE() WHERE id = ?');
        $updateIssue->bind_param('i', $issue_id);
        if ($updateIssue->execute()) {
            $updateBook = $conn->prepare('UPDATE books SET available_quantity = available_quantity + 1 WHERE id = ?');
            $updateBook->bind_param('i', $issue['book_id']);
            $updateBook->execute();
            setMessage('success', 'Book returned successfully.');
        } else {
            setMessage('danger', 'Failed to update return record.');
        }
    } else {
        setMessage('danger', 'Invalid issue record.');
    }

    redirect('return_book.php');
}

$stmt = $conn->prepare('SELECT ib.id, b.title, s.name, ib.issue_date, ib.return_date, ib.status FROM issued_books ib JOIN books b ON ib.book_id = b.id JOIN students s ON ib.student_id = s.id WHERE ib.status = "issued" ORDER BY ib.issue_date DESC');
$stmt->execute();
$issuedBooks = $stmt->get_result();

include '../includes/header.php';
showMessage();
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Return Book</h4>
        <div class="table-responsive">
            <table class="table table-bordered bg-white">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Student</th>
                        <th>Issue Date</th>
                        <th>Return Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $issuedBooks->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= $row['issue_date'] ?></td>
                            <td><?= $row['return_date'] ?></td>
                            <td>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="issue_id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-success">Mark Returned</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
