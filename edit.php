<?php
include('db.php');

if (!isset($_GET['id'])) {
    header("Location: view_books.php");
    exit();
}

$id = intval($_GET['id']);
$message = '';

$result = mysqli_query($conn, "SELECT * FROM books WHERE id = $id");
$book = mysqli_fetch_assoc($result);

if (!$book) {
    die("Book not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_name = mysqli_real_escape_string($conn, $_POST['book_name']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name'] ?? '');
    $issue_date = mysqli_real_escape_string($conn, $_POST['issue_date'] ?? '');
    $return_date = mysqli_real_escape_string($conn, $_POST['return_date'] ?? '');

    $query = "UPDATE books SET 
                book_name='$book_name',
                author='$author',
                category='$category',
                status='$status',
                student_name=" . ($student_name === '' ? "NULL" : "'$student_name'") . ",
                issue_date=" . ($issue_date === '' ? "NULL" : "'$issue_date'") . ",
                return_date=" . ($return_date === '' ? "NULL" : "'$return_date'") . "
              WHERE id=$id";

    if (mysqli_query($conn, $query)) {
        header("Location: view_books.php");
        exit();
    } else {
        $message = "Error updating book.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h1 class="mb-4 text-center">Edit Book</h1>

                    <?php if ($message !== ''): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Book Name</label>
                            <input type="text" name="book_name" class="form-control" value="<?php echo htmlspecialchars($book['book_name']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Author</label>
                            <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($book['author']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($book['category']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="Available" <?php echo ($book['status'] === 'Available') ? 'selected' : ''; ?>>Available</option>
                                <option value="Issued" <?php echo ($book['status'] === 'Issued') ? 'selected' : ''; ?>>Issued</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Student Name</label>
                            <input type="text" name="student_name" class="form-control" value="<?php echo htmlspecialchars($book['student_name'] ?? ''); ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Issue Date</label>
                                <input type="date" name="issue_date" class="form-control" value="<?php echo htmlspecialchars($book['issue_date'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Return Date</label>
                                <input type="date" name="return_date" class="form-control" value="<?php echo htmlspecialchars($book['return_date'] ?? ''); ?>">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Update Book</button>
                    </form>

                    <a href="view_books.php" class="btn btn-link w-100 mt-3">Back to Books</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>