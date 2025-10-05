<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db_connection.php';

// Handle book removal before rendering HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_book'])) {
    $bookId = intval($_POST['book_id']);
    if (($key = array_search($bookId, $_SESSION['cart'])) !== false) {
        unset($_SESSION['cart'][$key]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
        unset($_SESSION['cart_quantities'][$bookId]);
    }
    echo json_encode(["success" => true]);
    exit;
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

// Ensure cart is set and not empty
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<div class='text-center mt-5'>
            <h3>Your cart is empty.</h3>
            <a href='shop.php' class='btn btn-primary mt-3'>Continue Shopping</a>
          </div>";
    exit;
}

$cartItems = array_values($_SESSION['cart']);
$cartQuantities = $_SESSION['cart_quantities'] ?? array_fill_keys($cartItems, 1);
$placeholders = implode(',', array_fill(0, count($cartItems), '?'));

$query = "SELECT b.book_id, b.name, b.description, b.category, b.subcategory, b.format, 
                 b.page_number, b.mrp, b.price, bi.image_path 
          FROM books AS b 
          LEFT JOIN book_images AS bi ON b.book_id = bi.book_id 
          WHERE b.book_id IN ($placeholders)";

$stmt = $conn->prepare($query);
$stmt->bind_param(str_repeat('i', count($cartItems)), ...$cartItems);
$stmt->execute();
$result = $stmt->get_result();
$totalPrice = 0;


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background-color: #f5f5f5;
        }
        .cart-container {
            max-width: 950px;
            margin: auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .cart-item {
            transition: transform 0.3s;
        }
        .cart-item:hover {
            transform: scale(1.02);
        }
        .cart-item img {
            max-height: 140px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #ddd;
        }
        .remove-btn:hover {
            background-color: #dc3545;
            color: white;
        }
        .total-section {
            background: #eef2ff;
            padding: 15px;
            border-radius: 8px;
        }
    </style>
    <script>
        function updateTotal(bookId)
        {
            let price = parseFloat(document.getElementById("price-" + bookId).textContent);
            let quantity = document.getElementById("quantity-" + bookId).value;
            let subtotal = price * quantity;
            
            document.getElementById("subtotal-" + bookId).textContent = "₹" + subtotal.toFixed(2);

            updateCartTotal();
        }
        function updateCartTotal() {
            let totalPrice = 0;
            document.querySelectorAll('.subtotal').forEach(item => {
                totalPrice += parseFloat(item.textContent.replace('₹', '')) || 0;
            });
            document.getElementById('totalPrice').textContent = "₹" + totalPrice.toFixed(2);
        }

        function removeBook(bookId) {
            fetch(window.location.href, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `remove_book=1&book_id=${bookId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById("cart-item-" + bookId).remove();
                    updateCartTotal();
                } else {
                    alert("Failed to remove item. Please try again.");
                }
            })
            .catch(error => console.error("Error:", error));
        }
    </script>
</head>
<body>
    <?php include 'navbaar.php'; ?>

    <div class="container cart-container mt-5">
        <h2 class="text-center text-primary mb-4"><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h2>

        <?php while ($book = $result->fetch_assoc()): 
            $quantity = min($cartQuantities[$book['book_id']] ?? 1, 10);
            $subtotal = $book['price'] * $quantity;
            $totalPrice += $subtotal;
        ?>
            <div class="card mb-3 p-3 shadow-sm rounded cart-item" id="cart-item-<?= $book['book_id']; ?>">
                <div class="row g-3 align-items-center">
                    <div class="col-md-3 text-center">
                        <img src="<?= !empty($book['image_path']) ? '../images/' . htmlspecialchars($book['image_path']) : '../images/no-image.jpg'; ?>" 
                             class="img-fluid cart-item" 
                             alt="<?= htmlspecialchars($book['name']); ?>">
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold text-secondary"> <?= htmlspecialchars($book['name']); ?> </h5>
                        <p class="mb-1"><strong>Category:</strong> <?= htmlspecialchars($book['category']); ?></p>
                        <p class="mb-1"><strong>Format:</strong> <?= htmlspecialchars($book['format']); ?></p> 
                        <p class="mb-1 text-muted"><strong>MRP:</strong> <del>₹<?= htmlspecialchars($book['mrp']); ?></del></p>
                        <p class="mb-1 h5 text-success"><strong>Price:</strong> ₹<span id="price-<?= $book['book_id']; ?>"> <?= htmlspecialchars($book['price']); ?> </span></p>
                    </div>
                    <div class="col-md-3 text-end">
                        <label class="mb-1"><strong>Quantity:</strong></label>
                        <select class="form-select w-auto d-inline" id="quantity-<?= $book['book_id']; ?>" onchange="updateTotal(<?= $book['book_id']; ?>)">
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                                <option value="<?= $i; ?>" <?= ($i == $quantity) ? 'selected' : ''; ?>><?= $i; ?></option>
                            <?php endfor; ?>
                        </select>
                        <p class="mt-2"><strong>Subtotal:</strong> <span class="subtotal text-primary" id="subtotal-<?= $book['book_id']; ?>">₹<?= number_format($subtotal, 2); ?></span></p>
                        <button class="btn btn-outline-danger btn-sm remove-btn" onclick="removeBook(<?= $book['book_id']; ?>)"><i class="fas fa-trash"></i> Remove</button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>

        <div class="d-flex justify-content-between align-items-center total-section mt-4 shadow-sm">
            <h4 class="text-dark">Total: <span id="totalPrice" class="text-success">₹<?= number_format($totalPrice, 2); ?></span></h4>
            <form action="cart_orer.php" method="POST">
    <?php foreach ($cartItems as $bookId): ?>
        <input type="hidden" name="cart_books[]" value="<?= $bookId; ?>">
        <input type="hidden" name="cart_quantities[<?= $bookId; ?>]" id="hidden-quantity-<?= $bookId; ?>" value="<?= $cartQuantities[$bookId] ?? 1; ?>">
        <input type="hidden" name="cart_subtotals[<?= $bookId; ?>]" id="hidden-subtotal-<?= $bookId; ?>" value="<?= $subtotal; ?>">
    <?php endforeach; ?>
    <input type="hidden" name="total_price" id="hidden-total-price" value="<?= $totalPrice; ?>">
    <button type="submit" class="btn btn-success px-4"><i class="fas fa-credit-card"></i> Proceed to Checkout</button>
</form>

<script>
    function updateFormValues(bookId) {
        document.getElementById("hidden-quantity-" + bookId).value = document.getElementById("quantity-" + bookId).value;
        document.getElementById("hidden-subtotal-" + bookId).value = document.getElementById("subtotal-" + bookId).textContent.replace('₹', '');
        document.getElementById("hidden-total-price").value = document.getElementById("totalPrice").textContent.replace('₹', '');
    }

    document.querySelectorAll('.form-select').forEach(select => {
        select.addEventListener('change', function() {
            let bookId = this.id.split('-')[1];
            updateFormValues(bookId);
        });
    });
</script>
        </div>
    </div>
</body>
</html>


<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_book'])) {
    session_start();
    $bookId = intval($_POST['book_id']);
    if (($key = array_search($bookId, $_SESSION['cart'])) !== false) {
        unset($_SESSION['cart'][$key]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
        unset($_SESSION['cart_quantities'][$bookId]);
    }
    echo json_encode(["success" => true]);
    exit;
}

?>
