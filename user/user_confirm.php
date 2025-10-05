<?php
session_start();
include 'db_connection.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
session_regenerate_id(true); // Prevent session fixation attacks

// Handle "Back to Orders" button
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['back'])) {
    unset($_SESSION['book_id'], $_SESSION['quantity']);
    header("Location: shop.php");
    exit;
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Validate book_id from GET request
if (isset($_GET['book_id'])) {
    $book_id = filter_input(INPUT_GET, 'book_id', FILTER_VALIDATE_INT);
    if ($book_id) {
        $_SESSION['book_id'] = $book_id;
    } else {
        header("Location: shop.php");
        exit;
    }
}

// Fetch book details
$book = [];
if (isset($_SESSION['book_id'])) {
    $book_id = $_SESSION['book_id'];
    $query = "SELECT b.*, bi.image_path FROM books AS b 
              LEFT JOIN book_images AS bi ON b.book_id = bi.book_id 
              WHERE b.book_id = ?";

    $stmt = mysqli_prepare($conn, $query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $book_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $book = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }
}

// Redirect if no book is found
if (!$book) {
    header("Location: shop.php");
    exit;
}

// Handle order confirmation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_order'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Invalid request.");
    }

    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $_SESSION['book_name'] = $book['name'];
    $_SESSION['book_price'] = $book['price'];
    $_SESSION['quantity'] = $quantity;
    $_SESSION['total_price'] = $book['price'] * $quantity;

    // Redirect to payment page with quantity and total price
    header("Location: user_payment.php?book_id={$book_id}&quantity={$quantity}&total_price=" . $_SESSION['total_price']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirm Your Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .book-image {
            width: 100%;
            height: 250px;
            object-fit: contain;
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 5px;
        }
    </style>
    <script>
        function updateTotal() {
            let price = <?= json_encode($book['price']); ?>;
            let quantity = document.getElementById("quantity").value;
            let total = price * quantity;
            document.getElementById("total_price").innerText = "₹" + total;
        }
    </script>
</head>
<body class="bg-light">
    <?php require 'navbaar.php'; ?>

    <div class="container mt-5 pt-5">
        <div class="card shadow-lg p-4 border-0 rounded-4">
            <h2 class="text-center mb-4 text-primary">Confirm Your Purchase</h2>
            <div class="row align-items-center">
                <div class="col-md-4 text-center">
                    <img src="<?= !empty($book['image_path']) ? '../images/' . htmlspecialchars($book['image_path']) : '../images/no-image.jpg'; ?>" 
                         class="book-image shadow" 
                         alt="<?= htmlspecialchars($book['name']); ?>">
                </div>
                <div class="col-md-8">
                    <h4 class="fw-bold text-secondary"><?= htmlspecialchars($book['name']); ?></h4>
                    <p><strong>Description:</strong> <?= htmlspecialchars($book['description']); ?></p>
                    <p><strong>Category:</strong> <?= htmlspecialchars($book['category']); ?></p>
                    <p><strong>Subcategory:</strong> <?= htmlspecialchars($book['subcategory']); ?></p>
                    <p><strong>Format:</strong> <?= htmlspecialchars($book['format']); ?></p> <!-- ADDED FORMAT -->
                    <p><strong>Pages:</strong> <?= htmlspecialchars($book['page_number']); ?></p> <!-- ADDED PAGE NUMBER -->
                    <p><strong>MRP:</strong><del> ₹<?= htmlspecialchars($book['mrp']); ?> </del></p>
                    <p class="h5"><strong>Price:</strong> ₹<?= htmlspecialchars($book['price']); ?></p>

                    <form method="post" class="d-flex flex-column gap-3 mt-3">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
                        
                        <!-- Quantity Selection -->
                        <div class="d-flex align-items-center gap-3">
                            <label for="quantity"><strong>Quantity:</strong></label>
                            <select name="quantity" id="quantity" class="form-select w-auto" onchange="updateTotal()">
                                <?php for ($i = 1; $i <= 10; $i++): ?>
                                    <option value="<?= $i; ?>"><?= $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <!-- Updated Total Price -->
                        <p class="h5"><strong>Total Price:</strong> <span id="total_price">₹<?= htmlspecialchars($book['price']); ?></span></p>

                        <div class="d-flex gap-2">
                            <button type="submit" name="back" class="btn btn-secondary">Back to Orders</button>
                            <button class='btn btn-success' onclick='addToCart(<?php echo $book["book_id"]; ?>); showToast("Book added to cart!");'>
                    Add to Cart
                </button>
                            <button type="submit" name="confirm_order" class="btn btn-primary">Confirm Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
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

    <?php include 'footer.php'; ?>
</body>
</html>

<?php mysqli_close($conn); ?>
