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
  <title>Add Customer</title>
  <style>
    body { font-family: Arial; background-color: #f4f4f4; }
    .container { width: 400px; margin: 60px auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #333; }
    input, textarea { width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #ccc; border-radius: 5px; }
    button { background: #28a745; color: #fff; padding: 10px; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
    button:hover { background: #218838; }
    a { text-decoration: none; color: #007bff; display: block; text-align: center; margin-top: 10px; }
  </style>
</head>
<body>

<div class="container">
  <h2>Add Customer</h2>
  <form method="POST" action="">
    <input type="text" name="customer_name" placeholder="Customer Name" required>
    <input type="text" name="contact_number" placeholder="Contact Number">
    <input type="email" name="email" placeholder="Email">
    <textarea name="address" placeholder="Address"></textarea>
    <button type="submit" name="add_customer">Add Customer</button>
  </form>
  <a href="view_customer.php">View Customers</a>
</div>

</body>
</html>

<?php
if (isset($_POST['add_customer'])) {
    $name = $_POST['customer_name'];
    $contact = $_POST['contact_number'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $query = "INSERT INTO customers (customer_name, contact_number, email, address) 
              VALUES ('$name', '$contact', '$email', '$address')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Customer added successfully!'); window.location='view_customer.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
