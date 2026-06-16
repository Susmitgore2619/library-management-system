<?php
include('db.php');

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_id = $_POST['book_id'];

    $query = "UPDATE books SET status='Available' WHERE id='$book_id'";

    if (mysqli_query($conn, $query)) {
        $message = "Book returned successfully!";
    } else {
        $message = "Error returning book!";
    }
}

$books = mysqli_query($conn, "SELECT * FROM books WHERE status='Issued'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 500px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.15);
            text-align: center;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 25px;
        }

        select {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }

        button {
            background: #27ae60;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #219150;
        }

        .message {
            color: green;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .back {
            display: block;
            margin-top: 20px;
            text-decoration: none;
            color: #3498db;
            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Return Book</h1>

    <?php if ($message != "") { ?>
        <div class="message"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">

        <select name="book_id" required>
            <option value="">Select Issued Book</option>

            <?php while($row = mysqli_fetch_assoc($books)) { ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo $row['book_name']; ?>
                </option>
            <?php } ?>

        </select>

        <button type="submit">Return Book</button>

    </form>

    <a class="back" href="index.php">← Back to Home</a>

</div>

</body>
</html>