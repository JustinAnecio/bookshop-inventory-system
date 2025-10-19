<?php
include('db_connect.php');


// Check if the book ID is provided
if (!isset($_GET['id'])) {
    die("Book ID not found.");
}

$book_id = $_GET['id'];

// Fetch existing book details
$result = mysqli_query($conn, "SELECT * FROM books WHERE book_id = $book_id");
$book = mysqli_fetch_assoc($result);

if (!$book) {
    die("Book not found.");
}

// Update the book when form is submitted
if (isset($_POST['update_book'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $publisher = $_POST['publisher'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $update_query = "UPDATE books SET 
                        title='$title', 
                        author='$author', 
                        category='$category', 
                        publisher='$publisher', 
                        price='$price', 
                        quantity='$quantity'
                     WHERE book_id=$book_id";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Book updated successfully!'); window.location='view_book.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Book</title>
  <style>
    body { font-family: Arial; background-color: #f4f4f4; }
    .container { width: 400px; margin: 60px auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #333; }
    input { width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #ccc; border-radius: 5px; }
    button { background: #007bff; color: #fff; padding: 10px; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
    button:hover { background: #0056b3; }
    a { text-decoration: none; color: #007bff; display: block; text-align: center; margin-top: 10px; }
  </style>
</head>
<body>

<div class="container">
  <h2>Edit Book</h2>
  <form method="POST" action="">
    <input type="text" name="title" value="<?php echo $book['title']; ?>" required>
    <input type="text" name="author" value="<?php echo $book['author']; ?>" required>
    <input type="text" name="category" value="<?php echo $book['category']; ?>" required>
    <input type="text" name="publisher" value="<?php echo $book['publisher']; ?>" required>
    <input type="number" step="0.01" name="price" value="<?php echo $book['price']; ?>" required>
    <input type="number" name="quantity" value="<?php echo $book['quantity']; ?>" required>
    <button type="submit" name="update_book">Update Book</button>
  </form>
  <a href="view_book.php">Back to Book List</a>
</div>

</body>
</html>
