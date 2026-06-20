<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $stmt = $conn->prepare('DELETE FROM books WHERE id = ?');
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        setMessage('success', 'Book deleted successfully.');
    } else {
        setMessage('danger', 'Failed to delete book.');
    }
    redirect('manage_books.php');
}

$search = trim($_GET['search'] ?? '');
$sql = 'SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ? OR category LIKE ? ORDER BY id DESC';
$searchTerm = "%$search%";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ssss', $searchTerm, $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$books = $stmt->get_result();

include '../includes/header.php';
showMessage();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Manage Books</h4>
    <a href="add_book.php" class="btn btn-primary">Add Book</a>
</div>

<form method="get" class="mb-3">
    <div class="input-group">
        <input type="text" class="form-control" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by title, author, category or ISBN">
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>ISBN</th>
                <th>Qty</th>
                <th>Available</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($book = $books->fetch_assoc()): ?>
                <tr>
                    <td><?= $book['id'] ?></td>
                    <td><?= htmlspecialchars($book['title']) ?></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td><?= htmlspecialchars($book['category']) ?></td>
                    <td><?= htmlspecialchars($book['isbn']) ?></td>
                    <td><?= $book['quantity'] ?></td>
                    <td><?= $book['available_quantity'] ?></td>
                    <td>
                        <a href="edit_book.php?id=<?= $book['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="manage_books.php?delete_id=<?= $book['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this book?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
