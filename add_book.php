<?php
include('db.php');

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_name = trim($_POST['book_name']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);

    if ($book_name !== '' && $author !== '' && $category !== '') {
        $stmt = $conn->prepare("INSERT INTO books (book_name, author, category, status) VALUES (?, ?, ?, 'Available')");
        $stmt->bind_param("sss", $book_name, $author, $category);

        if ($stmt->execute()) {
            $message = "Book added successfully!";
        } else {
            $message = "Error adding book.";
        }

        $stmt->close();
    } else {
        $message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6fb;
            color: #1f2937;
        }

        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        .card {
            width: 100%;
            max-width: 560px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            padding: 36px 34px 28px;
        }

        h1 {
            margin: 0 0 26px;
            text-align: center;
            font-size: 44px;
            color: #1f3b63;
        }

        .message {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 15px;
            text-align: center;
            background: #eef2ff;
            color: #1e40af;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 18px;
            font-weight: 700;
            color: #111827;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            font-size: 16px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            background: #fff;
        }

        input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .btn {
            width: 100%;
            padding: 13px 16px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.1s ease;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .btn:active {
            transform: translateY(1px);
        }

        .footer-link {
            display: block;
            margin-top: 22px;
            text-align: center;
            text-decoration: none;
            font-size: 18px;
            color: #2563eb;
            font-weight: 700;
        }

        .footer-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            <h1>Add New Book</h1>

            <?php if ($message !== ''): ?>
                <div class="message"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="book_name">Book Name</label>
                    <input type="text" name="book_name" id="book_name" required>
                </div>

                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" name="author" id="author" required>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" name="category" id="category" required>
                </div>

                <button type="submit" class="btn">Add Book</button>
            </form>

            <a class="footer-link" href="index.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>