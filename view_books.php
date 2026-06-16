<?php
include('db.php');

$result = mysqli_query($conn, "SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books</title>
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
            padding: 40px 16px;
            display: flex;
            justify-content: center;
        }

        .card {
            width: 100%;
            max-width: 1100px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            padding: 34px;
        }

        h1 {
            margin: 0 0 28px;
            text-align: center;
            font-size: 44px;
            color: #1f3b63;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
            border-radius: 14px;
            overflow: hidden;
        }

        th, td {
            padding: 16px 14px;
            text-align: center;
            border: 1px solid #dbe3ef;
            font-size: 16px;
        }

        th {
            background: #2563eb;
            color: #fff;
            font-size: 17px;
            font-weight: 700;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        tr:hover {
            background: #eef6ff;
        }

        .status {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            min-width: 95px;
        }

        .available {
            background: #dcfce7;
            color: #166534;
        }

        .issued {
            background: #fee2e2;
            color: #991b1b;
        }

        .footer-link {
            display: block;
            margin-top: 24px;
            text-align: center;
            text-decoration: none;
            font-size: 18px;
            color: #2563eb;
            font-weight: 700;
        }

        .footer-link:hover {
            text-decoration: underline;
        }

        .empty {
            text-align: center;
            padding: 30px 10px;
            color: #64748b;
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .card {
                padding: 22px;
            }

            h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            <h1>Library Book List</h1>

            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Book Name</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Status</th>
                        </tr>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['book_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['author']); ?></td>
                                <td><?php echo htmlspecialchars($row['category']); ?></td>
                                <td>
                                    <span class="status <?php echo strtolower($row['status']) === 'issued' ? 'issued' : 'available'; ?>">
                                        <?php echo htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty">No books found in the library.</div>
            <?php endif; ?>

            <a class="footer-link" href="index.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>