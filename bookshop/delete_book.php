<?php
include('db_connect.php');

if (isset($_GET['id'])) {
    $book_id = $_GET['id'];
    $query = "DELETE FROM books WHERE book_id = $book_id";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Book deleted successfully!'); window.location='view_book.php';</script>";
    } else {
        echo "Error deleting book: " . mysqli_error($conn);
    }
} else {
    echo "<script>alert('Book ID not found.'); window.location='view_book.php';</script>";
}
?>
