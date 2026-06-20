<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

$issuedQuery = $conn->prepare('SELECT ib.id, b.title, s.name, ib.issue_date, ib.return_date, ib.status FROM issued_books ib JOIN books b ON ib.book_id = b.id JOIN students s ON ib.student_id = s.id WHERE ib.status = "issued" ORDER BY ib.issue_date DESC');
$issuedQuery->execute();
$issuedBooks = $issuedQuery->get_result();

$returnedQuery = $conn->prepare('SELECT ib.id, b.title, s.name, ib.issue_date, ib.return_date, ib.status FROM issued_books ib JOIN books b ON ib.book_id = b.id JOIN students s ON ib.student_id = s.id WHERE ib.status = "returned" ORDER BY ib.return_date DESC');
$returnedQuery->execute();
$returnedBooks = $returnedQuery->get_result();

$overdueQuery = $conn->prepare('SELECT ib.id, b.title, s.name, ib.return_date FROM issued_books ib JOIN books b ON ib.book_id = b.id JOIN students s ON ib.student_id = s.id WHERE ib.status = "issued" AND ib.return_date < CURDATE()');
$overdueQuery->execute();
$overdueBooks = $overdueQuery->get_result();

include '../includes/header.php';
showMessage();
?>

<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Issued Books</h4>
                <div class="table-responsive">
                    <table class="table table-bordered bg-white">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Student</th>
                                <th>Issue Date</th>
                                <th>Return Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $issuedBooks->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['title']) ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= $row['issue_date'] ?></td>
                                    <td><?= $row['return_date'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Returned Books</h4>
                <div class="table-responsive">
                    <table class="table table-bordered bg-white">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Student</th>
                                <th>Issue Date</th>
                                <th>Return Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $returnedBooks->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['title']) ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= $row['issue_date'] ?></td>
                                    <td><?= $row['return_date'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Overdue Books</h4>
                <div class="table-responsive">
                    <table class="table table-bordered bg-white">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Student</th>
                                <th>Return Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $overdueBooks->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['title']) ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= $row['return_date'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
