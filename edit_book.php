<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $quantity = max(0, (int)($_POST['quantity'] ?? 0));
    $available_quantity = max(0, (int)($_POST['available_quantity'] ?? 0));

    $stmt = $conn->prepare('UPDATE books SET title=?, author=?, category=?, isbn=?, quantity=?, available_quantity=? WHERE id=?');
    $stmt->bind_param('ssssiii', $title, $author, $category, $isbn, $quantity, $available_quantity, $id);

    if ($stmt->execute()) {
        setMessage('success', 'Book updated successfully.');
        redirect('manage_books.php');
    } else {
        setMessage('danger', 'Failed to update book.');
    }
}

$stmt = $conn->prepare('SELECT * FROM books WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book) {
    redirect('manage_books.php');
}

include '../includes/header.php';
showMessage();
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-3">Edit Book</h4>
        <form method="post">
            <input type="hidden" name="id" value="<?= $book['id'] ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Author</label>
                    <input type="text" class="form-control" name="author" value="<?= htmlspecialchars($book['author']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <input type="text" class="form-control" name="category" value="<?= htmlspecialchars($book['category']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">ISBN</label>
                    <input type="text" class="form-control" name="isbn" value="<?= htmlspecialchars($book['isbn']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Quantity</label>
                    <input type="number" class="form-control" name="quantity" min="0" value="<?= $book['quantity'] ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Available Quantity</label>
                    <input type="number" class="form-control" name="available_quantity" min="0" value="<?= $book['available_quantity'] ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Update Book</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
