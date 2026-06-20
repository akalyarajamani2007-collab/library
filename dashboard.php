<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth_check.php';

$stmt = $conn->prepare('SELECT COUNT(*) AS total_books FROM books');
$stmt->execute();
$totalBooks = $stmt->get_result()->fetch_assoc()['total_books'];

$stmt = $conn->prepare('SELECT COUNT(*) AS total_students FROM students');
$stmt->execute();
$totalStudents = $stmt->get_result()->fetch_assoc()['total_students'];

$stmt = $conn->prepare('SELECT COUNT(*) AS issued_books FROM issued_books WHERE status = "issued"');
$stmt->execute();
$issuedBooks = $stmt->get_result()->fetch_assoc()['issued_books'];

$stmt = $conn->prepare('SELECT COUNT(*) AS returned_books FROM issued_books WHERE status = "returned"');
$stmt->execute();
$returnedBooks = $stmt->get_result()->fetch_assoc()['returned_books'];

$stmt = $conn->prepare('SELECT SUM(available_quantity) AS available_books FROM books');
$stmt->execute();
$availableBooks = $stmt->get_result()->fetch_assoc()['available_books'] ?? 0;

include '../includes/header.php';
showMessage();
?>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-stat shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Books</h6>
                        <h3><?= $totalBooks ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded p-3 text-primary">
                        <i class="bi bi-book fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-stat shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Students</h6>
                        <h3><?= $totalStudents ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded p-3 text-success">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-stat shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Issued Books</h6>
                        <h3><?= $issuedBooks ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded p-3 text-warning">
                        <i class="bi bi-journal-arrow-up fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-stat shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Returned Books</h6>
                        <h3><?= $returnedBooks ?></h3>
                    </div>
                    <div class="bg-secondary bg-opacity-10 rounded p-3 text-secondary">
                        <i class="bi bi-arrow-return-left fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-stat shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Available Books</h6>
                        <h3><?= $availableBooks ?></h3>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded p-3 text-info">
                        <i class="bi bi-check-circle fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="card-title">Welcome</h5>
        <p class="mb-0">Manage books, students, issue/return records, and reports from this dashboard.</p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
