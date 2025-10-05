<?php
$conn = new mysqli("localhost", "root", "", "book_hives");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to Donate books!'); window.location.href='user_login.php';</script>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donated Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h2 fw-bold text-primary">
                    <i class="fas fa-book-open me-2"></i>Donated Books
                </h1>
                <p class="text-muted mb-0">Browse through all donated books</p>
            </div>
            <div>
                <a href="donate_book.php" class="btn btn-primary me-2">
                    <i class="fas fa-plus-circle me-1"></i> Donate Another Book
                </a>
                <a href="../user/index.php" class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px;">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </div>

        <!-- Books Grid -->
        <div class="row g-4">
            <?php

$logged_in_user = $_SESSION['user_id']; // Get logged-in user ID

$books = $conn->query("SELECT * FROM donate_books ORDER BY id DESC");
if ($books->num_rows > 0) {
    while ($book = $books->fetch_assoc()) {
        echo '
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0 text-truncate">
                        <i class="fas fa-book text-primary me-2"></i>' . htmlspecialchars($book['name']) . '
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-light text-dark me-2">
                                <i class="fas fa-graduation-cap text-primary me-1"></i> Class: ' . htmlspecialchars($book['class']) . '
                            </span>
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-language text-primary me-1"></i> ' . htmlspecialchars($book['medium']) . '
                            </span>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <i class="fas fa-map-marker-alt text-danger mt-1 me-2"></i>
                            <small>' . htmlspecialchars($book['address']) . '</small>
                        </div>
                        
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-phone-alt text-success me-2"></i>
                            <span>' . htmlspecialchars($book['mobile']) . '</span>
                        </div>
                    </div>
                    
                    <div class="book-images">';
                    
                    $images = $conn->query("SELECT * FROM donate_book_images WHERE book_id='{$book['id']}'");
                    if ($images->num_rows > 0) {
                        echo '<h6 class="small fw-bold mb-2">Book Images:</h6>
                        <div class="d-flex flex-wrap gap-2">';
                        while ($image = $images->fetch_assoc()) {
                            echo '<img src="' . htmlspecialchars($image['image_path']) . '" 
                                 class="img-thumbnail" 
                                 style="width: 80px; height: 80px; object-fit: cover;"
                                 alt="Book image">';
                        }
                        echo '</div>';
                    } else {
                        echo '<div class="alert alert-warning small mb-0">No images available</div>';
                    }
                    
                    echo '</div>
                </div>
                <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="far fa-clock me-1"></i> Donated on ' . date('M d, Y', strtotime($book['created_at'] ?? 'now')) . '
                    </small>';

                    // Show Delete button if the logged-in user donated the book
                    if ($book['user_id'] == $logged_in_user) {
                        echo '<a href="delete_donated_book.php?book_id=' . $book['id'] . '" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                              </a>';
                    } else {
                        // Show "Contact Donor" button for other users
                       
$donor_mobile = htmlspecialchars($book['mobile']);
$book_name = urlencode($book['name']); // Encode book name for URL
$message = urlencode("Hello, I am interested in buying the book '$book_name'. Is it still available?");

// WhatsApp link
$whatsapp_link = "https://wa.me/$donor_mobile?text=$message";

echo '<a href="' . $whatsapp_link . '" class="btn btn-success btn-sm" target="_blank">
        <i class="fab fa-whatsapp"></i> Contact on WhatsApp
      </a>';


                    }

                    echo '
                </div>
            </div>
        </div>';
    }
}
?>

         
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
