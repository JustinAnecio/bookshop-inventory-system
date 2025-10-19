<?php include('db_connect.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Record Sale</title>
  <style>
    body { font-family: Arial; background-color: #f4f4f4; }
    .container { width: 400px; margin: 60px auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #333; }
    select, input { width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #ccc; border-radius: 5px; }
    button { background: #28a745; color: #fff; padding: 10px; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
    button:hover { background: #218838; }
    a { text-decoration: none; color: #007bff; display: block; text-align: center; margin-top: 10px; }
  </style>
</head>
<body>

<div class="container">
  <h2>Record Sale</h2>
  <form method="POST" action="">
    <label>Customer:</label>
    <select name="customer_id" required>
      <option value="">Select Customer</option>
      <?php
      $customers = mysqli_query($conn, "SELECT * FROM customers");
      while ($c = mysqli_fetch_assoc($customers)) {
        echo "<option value='{$c['customer_id']}'>{$c['customer_name']}</option>";
      }
      ?>
    </select>

    <label>Book:</label>
    <select name="book_id" required>
      <option value="">Select Book</option>
      <?php
      $books = mysqli_query($conn, "SELECT * FROM books WHERE quantity > 0");
      while ($b = mysqli_fetch_assoc($books)) {
        echo "<option value='{$b['book_id']}'>{$b['title']} ({$b['quantity']} in stock)</option>";
      }
      ?>
    </select>

    <input type="number" name="quantity_sold" placeholder="Quantity Sold" required>
    <button type="submit" name="record_sale">Record Sale</button>
  </form>
  <a href="view_book.php">Back to Books</a>
</div>

</body>
</html>

<?php
if (isset($_POST['record_sale'])) {
    $customer_id = $_POST['customer_id'];
    $book_id = $_POST['book_id'];
    $quantity_sold = $_POST['quantity_sold'];

    // Get book details
    $book_result = mysqli_query($conn, "SELECT * FROM books WHERE book_id = $book_id");
    $book = mysqli_fetch_assoc($book_result);

    if ($book['quantity'] < $quantity_sold) {
        echo "<script>alert('Not enough stock!');</script>";
    } else {
        $total_price = $book['price'] * $quantity_sold;

        // Insert into sales table
        mysqli_query($conn, "INSERT INTO sales (book_id, customer_id, quantity_sold, total_price)
                             VALUES ('$book_id', '$customer_id', '$quantity_sold', '$total_price')");

        // Update stock
        $new_quantity = $book['quantity'] - $quantity_sold;
        mysqli_query($conn, "UPDATE books SET quantity = $new_quantity WHERE book_id = $book_id");

        echo "<script>alert('Sale recorded successfully!'); window.location='view_book.php';</script>";
    }
}
?>
