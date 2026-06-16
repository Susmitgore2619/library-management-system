<?php
include('db.php');

$message = '';
$messageClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = $_POST['book_id'] ?? '';

    if ($book_id !== '') {
        $stmt = $conn->prepare("UPDATE books SET status = 'Issued' WHERE id = ?");
        $stmt->bind_param("i", $book_id);

        if ($stmt->execute()) {
            header("Location: view_books.php");
            exit();
        } else {
            $message = "Error issuing book.";
            $messageClass = "error";
        }

        $stmt->close();
    } else {
        $message = "Please select a book.";
        $messageClass = "error";
    }
}

$result = $conn->query("SELECT id, book_name FROM books WHERE status = 'Available'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Book</title>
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
            max-width: 520px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            padding: 34px 30px 28px;
        }

        h1 {
            margin: 0 0 24px;
            text-align: center;
            font-size: 42px;
            color: #1f3b63;
        }

        .message {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 15px;
        }

        .message.error {
            background: #ffe8e8;
            color: #a40000;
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

        select {
            width: 100%;
            padding: 12px 14px;
            font-size: 16px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #fff;
            outline: none;
        }

        select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .btn {
            width: 100%;
            padding: 12px 16px;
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

        .empty-state {
            text-align: center;
            padding: 14px 0;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            <h1>Issue Book</h1>

            <?php if (!empty($message)) : ?>
                <div class="message <?php echo htmlspecialchars($messageClass); ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($result && $result->num_rows > 0) : ?>
                <form method="post">
                    <div class="form-group">
                        <label for="book_id">Select Book</label>
                        <select name="book_id" id="book_id" required>
                            <option value="">-- Choose a book --</option>
                            <?php while ($row = $result->fetch_assoc()) : ?>
                                <option value="<?php echo $row['id']; ?>">
                                    <?php echo htmlspecialchars($row['book_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn">Issue Book</button>
                </form>
            <?php else : ?>
                <div class="empty-state">No available books to issue.</div>
            <?php endif; ?>

            <a class="footer-link" href="index.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>