<?php
session_start();
include 'db_connection.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$query = "SELECT username, mobile, address FROM users WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo "<p>User details not found.</p>";
    exit;
}

// Ensure form data exists before accessing it
$bookIds = isset($_POST['cart_books']) ? $_POST['cart_books'] : [];
$quantities = isset($_POST['cart_quantities']) ? $_POST['cart_quantities'] : [];

if (empty($bookIds) || empty($quantities)) {
    echo "<p class='alert alert-warning'>No books selected for purchase.</p>";
    exit;
}

$total_price = 0;
$delivery_charge = 50;
$platform_fee = 20;
$discount = 30;
$book_details = [];

// Fetch book details and calculate total
foreach ($bookIds as $book_id) {
    if (!isset($quantities[$book_id]) || $quantities[$book_id] <= 0) {
        continue; // Skip invalid book entries
    }

    $quantity = (int) $quantities[$book_id];

    $query = "SELECT name, price FROM books WHERE book_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $book_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $book = mysqli_fetch_assoc($result);

    if ($book) {
        $book_total = $book['price'] * $quantity;
        $total_price += $book_total;
        $book_details[] = [
            'id' => $book_id,
            'title' => $book['name'],
            'price' => $book['price'],
            'quantity' => $quantity,
            'total' => $book_total
        ];
    }
}

// Final price calculation
$total_price += $delivery_charge + $platform_fee - $discount;

// Store book details and total price in session
$_SESSION['cart_books'] = $book_details;
$_SESSION['total_price'] = $total_price;

$razorpay_key_id = "rzp_test_lDVYcco2RkED4j"; // Replace with live key in production
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Secure Payment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
   
    <style>
         body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 25px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .header {
            font-size: 1.8rem;
            font-weight: 600;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 25px;
        }
        .info-card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid #e67e22;
        }
        .info-card p {
            margin: 10px 0;
            color: #2c3e50;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .order-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        .order-summary p {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            color: #34495e;
        }
        .payment-methods {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
        }
        .payment-option {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 2px solid #eee;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .payment-option:hover, .payment-option.active {
            border-color: #e67e22;
            background: #fff7f0;
        }
        .pay-btn {
            width: 100%;
            background: #e67e22;
            border: none;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .pay-btn:hover {
            background: #d35400;
        }
        .payment-icon {
            margin-right: 10px;
            color: #e67e22;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2>Secure Payment Gateway</h2>
        
        <div class="info-card">
        <h5><i class="fas fa-user-circle"></i> Delivery Information</h5>

        <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        <p><strong>Mobile:</strong> <?php echo htmlspecialchars($user['mobile']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
        </div>
        <div class="order-summary">
        <h5><i class="fas fa-shopping-cart"></i> Order Summary</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Quantity</th>
                    <th>Price (₹)</th>
                    <th>Subtotal (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($book_details as $book): ?>
                    <tr>
                        <td><?= htmlspecialchars($book['title']); ?></td>
                        <td><?= $book['quantity']; ?></td>
                        <td><?= number_format($book['price'], 2); ?></td>
                        <td><?= number_format($book['total'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p><span>Delivery Charge:</span> <span>₹<?php echo number_format($delivery_charge, 2); ?></span></p>
            <p><span>Platform Fee:</span> <span>₹<?php echo number_format($platform_fee, 2); ?></span></p>
            <p class="text-success"><span>Discount:</span> <span>-₹<?php echo number_format($discount, 2); ?></span></p>
            <p class="fw-bold"><span>Total Amount:</span> <span>₹<?php echo number_format($total_price, 2); ?></span></p>
        
        <p><strong>Grand Total:</strong> ₹<?= number_format($total_price, 2); ?></p>
        </div>
        <div class="payment-methods">
            <h5><i class="fas fa-credit-card"></i> Payment Methods</h5>
        <form id="paymentForm">
        <div class="payment-option">
                    <input type="radio" name="payment" id="cod" value="cod" checked>
                    <label for="cod"><i class="fas fa-money-bill-wave payment-icon"></i>Cash on Delivery</label>
                </div>
                <div class="payment-option">
                    <input type="radio" name="payment" id="upi" value="upi">
                    <label for="upi"><i class="fas fa-mobile-alt payment-icon"></i>UPI Payment</label>
                </div>
                <div class="payment-option">
                    <input type="radio" name="payment" id="card" value="card">
                    <label for="card"><i class="fas fa-credit-card payment-icon"></i>Credit/Debit Card</label>
                </div>
                <button type="submit" class="btn pay-btn mt-3">Proceed to Pay</button>
                 </form>
    </div>
    </div>

    <script>
  document.getElementById('paymentForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const selectedPayment = document.querySelector('input[name="payment"]:checked').value;
    const totalAmount = <?php echo $total_price; ?>;
    const books = <?php echo json_encode($book_details); ?>;
    const orderId = "<?php echo uniqid('ORDER_'); ?>";  // Generate unique order ID
    const orderStatus = "Pending";  // Default status

    // Store order ID and status in session (Optional)
    fetch('store_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `order_id=${orderId}&order_status=${orderStatus}`
    });

    if (selectedPayment === 'cod') {
        // For COD, order is confirmed immediately
        window.location.href = `cart_create.php?order_id=${orderId}&order_status=Pending&payment_method=cod&payment_id=NULL`;
    } else {
        const options = {
            "key": "<?php echo $razorpay_key_id; ?>",
            "amount": totalAmount * 100,
            "currency": "INR",
            "name": "Book Hives",
            "description": "Order Payment",
            "handler": function (response) {
                const paymentId = response.razorpay_payment_id; // Capture payment ID
                alert('Payment successful! Order confirmed.');
                window.location.href = `cart_create.php?order_id=${orderId}&order_status=completed&payment_id=${paymentId}&payment_method=${selectedPayment}`;
            },
            "method": {
                "upi": selectedPayment === 'upi',
                "card": selectedPayment === 'card'
            },
            "theme": { "color": "#e67e22" }
        };
        const rzp = new Razorpay(options);
        rzp.open();
    }
});



    </script>
</body>
</html>
