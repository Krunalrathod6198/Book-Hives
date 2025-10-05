<?php 

include "db_connection.php"; 
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
    $bookId = $_POST['book_id'];
    
    if (!in_array($bookId, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $bookId;
    }
}
?>
<?php 
include "db_connection.php"; 

// Fetch categories
$categoryQuery = "SELECT DISTINCT category FROM books WHERE category IS NOT NULL";
$categoryResult = $conn->query($categoryQuery);

// Get selected category and search keyword
$selectedCategory = $_GET['category'] ?? '';
$searchKeyword = $_GET['search'] ?? '';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book Store</title>
    
    <!-- Bootstrap & AOS Animation -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />

    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(135deg, #eef2f3, #d9e8fc);
            font-family: 'Poppins', sans-serif;
        }

        .container {
            max-width: 1200px;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
        }

        /* Search Bar */
        .search-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .search-bar input {
            border-radius: 25px;
            padding: 12px;
            font-size: 1rem;
            width: 50%;
        }

        /* Category Boxes */
        .category-block {
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
            background: #ffffff;
            box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
            font-weight: bold;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 60px;
            font-size: 0.9rem;
        }

        .category-block:hover {
            background: linear-gradient(45deg, #007bff, #6610f2);
            color: white;
            transform: scale(1.05);
        }

        /* Book Cards */
        .book-card {
            border-radius: 10px;
            transition: 0.3s;
            box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Book Image (Full Display, Same Size for All Cards) */
        .book-img {
            width: 100%;
            height: 250px;
            object-fit: contain;
            padding: 10px;
            background: #fff;
            border-bottom: 1px solid #ddd;
        }

        .card-body {
            flex-grow: 1;
            text-align: center;
            padding: 15px;
        }

        .card-title {
            font-size: 1rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }

        .card-text {
            font-size: 0.85rem;
            color: #555;
        }

        .btn-success {
            border-radius: 20px;
            font-size: 0.9rem;
            padding: 6px 12px;
            transition: 0.3s;
        }

        .btn-success:hover {
            background: #28a745;
            transform: scale(1.1);
        }
    </style>
</head>

<body>
    <?php require 'navbaar.php'; ?>

    <div class="container mt-5 pt-5">
        <h1 class="mb-4 text-center" data-aos="fade-down">Book Store</h1>

        <!-- Search Bar -->
        <form class="search-bar mb-4" action="shop.php" method="GET">
            <input class="form-control" type="text" name="search" placeholder="Search for books..." value="<?php echo htmlspecialchars($searchKeyword); ?>">
            <button class="btn btn-primary" type="submit">Search</button>
            <a href="shop.php" class="btn btn-secondary">See All Books</a>
        </form>

        <!-- Category Blocks -->
        <div class="row g-2 mb-4">
            <?php while ($category = $categoryResult->fetch_assoc()): ?>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6" data-aos="fade-up">
                    <div class="category-block" onclick="filterByCategory('<?php echo urlencode($category['category']); ?>')">
                        <h6><?php echo htmlspecialchars($category['category']); ?></h6>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Books List -->
        <div id="book-list" class="row g-4">
            <?php
            // Fetch books
            $query = "SELECT b.book_id, b.name, b.price, b.category, b.subcategory, bi.image_path 
                      FROM books AS b 
                      LEFT JOIN book_images AS bi ON b.book_id = bi.book_id 
                      WHERE 1=1";

            $params = [];
            $types = "";

            if (!empty($selectedCategory)) {
                $query .= " AND b.category = ?";
                $params[] = $selectedCategory;
                $types .= "s";
            }

            if (!empty($searchKeyword)) {
                $query .= " AND (b.name LIKE ? OR b.category LIKE ?)";
                $searchTerm = "%$searchKeyword%";
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $types .= "ss";
            }

            $stmt = $conn->prepare($query);
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($book = $result->fetch_assoc()) {
                    echo "<div class='col-lg-3 col-md-4 col-sm-6' data-aos='zoom-in'>";
                    echo "<div class='card book-card'>";

                    $imagePath = !empty($book['image_path']) ? "../images/" . htmlspecialchars($book['image_path']) : "../images/no-image.jpg";
                    echo "<img src='$imagePath' class='book-img' alt='" . htmlspecialchars($book['name']) . "'>";

                    echo "<div class='card-body'>";
                    echo "<h5 class='card-title'>" . htmlspecialchars($book['name']) . "</h5>";
                    echo "<p class='card-text'><b>Category:</b> " . htmlspecialchars($book['category']) . "</p>";
                    echo "<p class='card-text'><b>Price: ₹" . htmlspecialchars($book['price']) . "</b></p>";
                    echo "<button class='btn btn-success' onclick='confirmPurchase(" . $book['book_id'] . ")'>Buy Now</button>";
                    ?>
                   
                <?php
                    echo "</div></div></div>";
                }
            } else {
                echo "<p class='text-center'>No books found.</p>";
            }
            ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();

        function filterByCategory(category) {
            window.location.href = `shop.php?category=${category}`;
        }

        function confirmPurchase(bookid) {
            window.location.href = `user_confirm.php?book_id=${bookid}`;
        }

        function addToCart(bookid) {
        fetch('shop.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `book_id=${bookid}`
        }).then(response => response.text())
        .then(data => {
            alert("Book added to cart!");
        });
    }
    </script>
<script src="toast_notifications.js"></script>
<?php
include('footer.php');
?>

</body>
</html>
