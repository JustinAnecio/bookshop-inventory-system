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
  <title>View Books</title>
  <style>
    body { font-family: Arial; background-color: #f4f4f4; }
    .container { width: 80%; margin: 50px auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
    th { background-color: #007bff; color: #fff; }
    tr:hover { background-color: #f1f1f1; }
    a.btn { padding: 6px 12px; border-radius: 4px; color: #fff; text-decoration: none; }
    .edit { background-color: #28a745; }
    .delete { background-color: #dc3545; }
    .add { background-color: #007bff; display: inline-block; margin-bottom: 15px; }
  </style>
</head>
<body>

<div class="container">
  <h2>Book List</h2>
  <a href="add_book.php" class="btn add">Add New Book</a>
  <table>
    <tr>
      <th>ID</th>
      <th>Title</th>
      <th>Author</th>
      <th>Category</th>
      <th>Publisher</th>
      <th>Price</th>
      <th>Quantity</th>
      <th>Actions</th>
    </tr>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM books");
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>
              <td>{$row['book_id']}</td>
              <td>{$row['title']}</td>
              <td>{$row['author']}</td>
              <td>{$row['category']}</td>
              <td>{$row['publisher']}</td>
              <td>{$row['price']}</td>
              <td>{$row['quantity']}</td>
              <td>
                <a href='edit_book.php?id={$row['book_id']}' class='btn edit'>Edit</a>
                <a href='delete_book.php?id={$row['book_id']}' class='btn delete' onclick=\"return confirm('Are you sure?')\">Delete</a>
              </td>
            </tr>";
    }
    ?>
  </table>
</div>

</body>
</html>
