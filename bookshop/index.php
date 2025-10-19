<?php
session_start();
include('db_connect.php'); // safe to include even if DB/table doesn't exist yet

// Try to get latest books (show at most 5). If table doesn't exist, fail gracefully.
$latest_books = [];
if ($conn) {
    $q = "SHOW TABLES LIKE 'books'";
    $chk = mysqli_query($conn, $q);
    if ($chk && mysqli_num_rows($chk) > 0) {
        $res = mysqli_query($conn, "SELECT book_id, title, author, price, quantity FROM books ORDER BY added_date DESC LIMIT 5");
        if ($res) {
            while ($r = mysqli_fetch_assoc($res)) {
                $latest_books[] = $r;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Bookshop Inventory — Home</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    :root{--accent:#007bff;--card:#fff;--bg:#f4f6f8}
    body{margin:0;font-family:Inter,Segoe UI,Arial;background:var(--bg);color:#222}
    .wrap{max-width:1000px;margin:40px auto;padding:20px}
    header{display:flex;align-items:center;justify-content:space-between;gap:10px}
    .brand{display:flex;align-items:center;gap:12px}
    .logo{width:52px;height:52px;border-radius:10px;background:var(--accent);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:20px}
    h1{margin:0;font-size:20px}
    .nav a{margin-left:10px;text-decoration:none;color:var(--accent);padding:8px 12px;border-radius:8px;background:transparent;border:1px solid transparent}
    .nav a.btn{background:var(--accent);color:#fff;border-color:var(--accent)}
    .hero{margin-top:18px;padding:22px;border-radius:12px;background:linear-gradient(90deg,#fff,#fff);box-shadow:0 6px 18px rgba(0,0,0,0.05);display:flex;flex-wrap:wrap;gap:20px;align-items:center}
    .hero-left{flex:1;min-width:240px}
    .hero-right{min-width:240px}
    .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin-top:20px}
    .card{background:var(--card);padding:14px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.04)}
    table{width:100%;border-collapse:collapse}
    th,td{padding:8px;text-align:left;border-bottom:1px solid #eee;font-size:14px}
    .muted{color:#666;font-size:13px}
    footer{margin-top:26px;text-align:center;color:#666;font-size:13px}
    a.link{color:var(--accent);text-decoration:none}
    @media (max-width:640px){header{flex-direction:column;align-items:flex-start}}
  </style>
</head>
<body>
  <div class="wrap">
    <header>
      <div class="brand">
        <div class="logo">BI</div>
        <div>
          <h1>Bookshop Inventory</h1>
        </div>
      </div>
    </header>

    <section class="hero">
      <div class="hero-left">
        <h2 style="margin:0 0 8px 0">Welcome to your Bookshop Inventory</h2>
        <p class="muted" style="margin:0 0 12px 0">
          Manage books, customers, and sales easily. Use the links below to add books, add customers, or record sales.
        </p>

        <div class="cards">
          <div class="card">
            <strong>Add book</strong>
            <div class="muted" style="margin-top:6px">Add new book details (title, author, category, publisher, price, quantity).</div>
            <div style="margin-top:10px"><a class="link" href="add_book.php">Go to Add Book →</a></div>
          </div>

          <div class="card">
            <strong>View books</strong>
            <div class="muted" style="margin-top:6px">See your inventory, edit or delete items.</div>
            <div style="margin-top:10px"><a class="link" href="view_book.php">Go to View Books →</a></div>
          </div>

          <div class="card">
            <strong>Customers & Sales</strong>
            <div class="muted" style="margin-top:6px">Add customers and record sales when a customer buys a book.</div>
            <div style="margin-top:10px"><a class="link" href="view_customer.php">Customers →</a> • <a class="link" href="record_sale.php">Record Sale →</a></div>
          </div>
        </div>
      </div>

      <div class="hero-right card">
        <h3 style="margin:0 0 10px 0">Latest books</h3>

        <?php if (count($latest_books) === 0): ?>
          <div class="muted">No books found yet. <a class="link" href="add_book.php">Add your first book</a>.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr><th>Title</th><th class="muted">Author</th><th>Price</th><th>Qty</th></tr>
            </thead>
            <tbody>
              <?php foreach ($latest_books as $b): ?>
                <tr>
                  <td><?php echo htmlspecialchars($b['title']); ?></td>
                  <td class="muted"><?php echo htmlspecialchars($b['author']); ?></td>
                  <td>₱<?php echo number_format($b['price'],2); ?></td>
                  <td><?php echo (int)$b['quantity']; ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <div style="margin-top:10px;text-align:right"><a class="link" href="view_book.php">View all books →</a></div>
        <?php endif; ?>
      </div>
    </section>

    <footer>
      &copy; <?php echo date("Y"); ?> Bookshop Inventory — Made with ❤️ by Justin Anecio
    </footer>
  </div>
</body>
</html>
