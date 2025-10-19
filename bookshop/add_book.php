<?php include('db_connect.php'); ?>
<!-- Back button: place this near the top of the page -->
<style>
  .back-btn {
    display:inline-block;
    padding:8px 12px;
    margin-bottom:12px;
    border-radius:8px;
    background:#f0f0f0;
    border:1px solid #ddd;
    color:#333;
    text-decoration:none;
    font-size:14px;
  }
  .back-btn:hover { background:#e9ecef; }
</style>

<a href="index.php" class="back-btn" id="backBtn">← Back</a>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Book</title>
  <style>
    body { font-family: Arial; background-color: #f4f4f4; }
    .container { width: 400px; margin: 60px auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #333; }
    input, select { width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #ccc; border-radius: 5px; }
    button { background: #28a745; color: #fff; padding: 10px; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
    button:hover { background: #218838; }
    a { text-decoration: none; color: #007bff; display: block; text-align: center; margin-top: 10px; }
  </style>
</head>
<body>

<div class="container">
  <h2>Add Book</h2>
  <form method="POST" action="">
    <input type="text" name="title" placeholder="Book Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="text" name="publisher" placeholder="Publisher" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <button type="submit" name="add_book">Add Book</button>
  </form>
  <a href="view_book.php">View All Books</a>
</div>

</body>
</html>

<?php
if (isset($_POST['add_book'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $publisher = $_POST['publisher'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $query = "INSERT INTO books (title, author, category, publisher, price, quantity) 
              VALUES ('$title', '$author', '$category', '$publisher', '$price', '$quantity')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Book added successfully!'); window.location='view_book.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
