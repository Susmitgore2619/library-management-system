<?php
include('db.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM books WHERE id = $id");
}

header("Location: view_books.php");
exit();
?>