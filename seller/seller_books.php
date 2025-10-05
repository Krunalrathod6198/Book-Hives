<?php
require "db_connection.php";
session_start();

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit;
}

$seller_id = $_SESSION['seller_id'];

$query = "SELECT books.book_id, books.name, books.description, books.price, 
                 book_images.image_path 
          FROM books 
          LEFT JOIN book_images ON books.book_id = book_images.book_id 
          WHERE books.seller_id = ?";

$select = $conn->prepare($query);
$select->bind_param("i", $seller_id);
$select->execute();
$result = $select->get_result();

$books = [];

while ($row = $result->fetch_assoc()) {
    $book_id = $row['book_id'];
    if (!isset($books[$book_id])) {
        $books[$book_id] = [
            'id' => $book_id,
            'name' => $row['name'],
            'description' => $row['description'],
            'price' => $row['price'],
            'image' => $row['image_path'] ?? ''
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Seller's Books</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

  <!-- AOS Animation -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />

  <!-- Custom Style -->
  <style>
    body {
      background: linear-gradient(to right, #f0f4ff, #e0f7ff);
      font-family: 'Poppins', sans-serif;
    }

    .container {
      max-width: 1200px;
    }

    .page-heading {
      text-align: center;
      font-weight: 700;
      color: #003566;
      margin-bottom: 40px;
      position: relative;
    }

    .page-heading::after {
      content: '';
      width: 100px;
      height: 4px;
      background-color: #198754;
      display: block;
      margin: 10px auto 0;
      border-radius: 2px;
    }

    .card {
      border: none;
      border-radius: 16px;
      overflow: hidden;
      transition: all 0.3s ease-in-out;
      height: 100%;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
    }

    .book-image {
      width: 100%;
      height: 240px;
      object-fit: contain;
      padding: 12px;
      background-color: #fff;
      transition: transform 0.3s;
    }

    .card:hover .book-image {
      transform: scale(1.03);
    }

    .card-title {
      font-size: 1.2rem;
      font-weight: 600;
      color: #333;
    }

    .card-text {
      font-size: 0.95rem;
      color: #555;
    }

    .price {
      font-weight: bold;
      color: #198754;
    }

    .card-footer {
      background-color: transparent;
      border-top: none;
      display: flex;
      justify-content: center;
      gap: 10px;
    }

    .btn-custom {
      width: 48%;
      border: none;
      border-radius: 50px;
      transition: all 0.3s ease-in-out;
    }

    .btn-primary {
      background: linear-gradient(to right, #0066ff, #0099ff);
    }

    .btn-primary:hover {
      background: linear-gradient(to right, #0044cc, #0077cc);
    }

    .btn-danger {
      background: linear-gradient(to right, #ff4b2b, #ff416c);
    }

    .btn-danger:hover {
      background: linear-gradient(to right, #e60023, #ff2d55);
    }

    .empty-message {
      text-align: center;
      font-size: 1.2rem;
      color: #888;
      margin-top: 30px;
      animation: fadeIn 1s ease-in;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <?php require 'navbaar.php'; ?>
<br>
  <div class="container mt-5 mb-5">
    <h2 class="page-heading"><i class="fas fa-book"></i> Your Listed Books</h2>

    <div class="row row-cols-1 row-cols-md-3 g-4">
      <?php if (!empty($books)): ?>
        <?php foreach ($books as $book): ?>
          <div class="col" data-aos="zoom-in">
            <div class="card h-100 shadow-sm">
              <img src="../images/<?php echo !empty($book['image']) ? htmlspecialchars($book['image']) : 'default-book.jpg'; ?>" class="book-image" alt="Book Image">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?php echo htmlspecialchars($book['name']); ?></h5>
                <p class="card-text"><?php echo htmlspecialchars(substr($book['description'], 0, 80)) . '...'; ?></p>
                <p class="price">₹<?php echo htmlspecialchars($book['price']); ?></p>
              </div>
              <div class="card-footer">
                <a href="edit_book.php?book_id=<?php echo $book['id']; ?>" class="btn btn-primary btn-sm btn-custom">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <a href="delete_book.php?book_id=<?php echo $book['id']; ?>" class="btn btn-danger btn-sm btn-custom" onclick="return confirm('Are you sure you want to delete this book?')">
                  <i class="fas fa-trash-alt"></i> Delete
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <p class="empty-message">📚 No books listed yet! Add some to start selling.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <?php include 'footer.php'; ?>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, once: true });
  </script>
</body>
</html>
