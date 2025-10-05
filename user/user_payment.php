<?php
session_start();
include 'db_connection.php';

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

// Get book details
$book_id = isset($_SESSION['book_id']) ? $_SESSION['book_id'] : null;
$quantity = isset($_SESSION['quantity']) ? intval($_SESSION['quantity']) : 1;
$book_price = 0;

if ($book_id) {
    $query = "SELECT price FROM books WHERE book_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $book_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $book = mysqli_fetch_assoc($result);

    if ($book) {
        $book_price = floatval($book['price']);
    }
}

// Calculate total price
$subtotal = $book_price * $quantity;
$delivery_charge = 50;
$platform_fee = 20;
$discount = 30;
$total_price = $subtotal + $delivery_charge + $platform_fee - $discount;

$razorpay_key_id = "rzp_test_lDVYcco2RkED4j"; // Replace with your Razorpay Key ID
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        padding-bottom: 60px;
    }
    .container {
        max-width: 850px;
        margin: 50px auto;
        padding: 30px;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        animation: fadeInUp 0.8s ease;
    }
    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(40px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .header {
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        text-align: center;
        margin-bottom: 30px;
        border-bottom: 2px solid #e67e22;
        padding-bottom: 10px;
        display: inline-block;
    }
    .info-card, .order-summary, .payment-methods {
        background: #fdfdfd;
        padding: 20px 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        transition: all 0.3s ease-in-out;
        border: 1px solid #eee;
    }
    .info-card h5, .order-summary h5, .payment-methods h5 {
        font-weight: 600;
        color: #e67e22;
        margin-bottom: 15px;
    }
    .info-card p, .order-summary p {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 10px 0;
        color: #34495e;
        font-size: 15px;
    }
    .order-summary p.fw-bold {
        font-weight: 700;
        font-size: 16px;
    }
    .payment-option {
        padding: 15px 20px;
        border-radius: 10px;
        border: 2px solid #eee;
        margin-bottom: 15px;
        transition: all 0.3s;
        background-color: #fff;
        display: flex;
        align-items: center;
        cursor: pointer;
    }
    .payment-option:hover, .payment-option input:checked ~ label {
        border-color: #e67e22;
        background-color: #fff8f0;
    }
    .payment-option input[type="radio"] {
        margin-right: 15px;
    }
    .payment-option label {
        font-size: 16px;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        cursor: pointer;
        width: 100%;
    }
    .payment-icon {
        color: #e67e22;
        font-size: 18px;
    }
    .pay-btn {
        width: 100%;
        background: #e67e22;
        border: none;
        padding: 14px;
        color: white;
        font-size: 16px;
        font-weight: 600;
        border-radius: 10px;
        transition: 0.3s;
    }
    .pay-btn:hover {
        background: #d35400;
    }

    @media (max-width: 576px) {
        .info-card p, .order-summary p {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }
        .payment-option {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

</head>
<body>
    <div class="container">
        <div class="header">Secure Payment Gateway</div>
        <div class="info-card">
            <h5><i class="fas fa-user-circle"></i> Delivery Information</h5>
            <p><strong>Username:</strong> <span><?php echo htmlspecialchars($user['username']); ?></span></p>
            <p><strong>Mobile:</strong> <span><?php echo htmlspecialchars($user['mobile']); ?></span></p>
            <p><strong>Address:</strong> <span><?php echo htmlspecialchars($user['address']); ?></span></p>
        </div>
        <div class="order-summary">
            <h5><i class="fas fa-shopping-cart"></i> Order Summary</h5>
            <p><span>Book Price:</span> <span>₹<?php echo number_format($book_price, 2); ?></span></p>
            <p><span>Book Quantity:</span> <span><?php echo number_format($quantity); ?></span></p>

            <p><span>Delivery Charge:</span> <span>₹<?php echo number_format($delivery_charge, 2); ?></span></p>
            <p><span>Platform Fee:</span> <span>₹<?php echo number_format($platform_fee, 2); ?></span></p>
            <p class="text-success"><span>Discount:</span> <span>-₹<?php echo number_format($discount, 2); ?></span></p>
            <p class="fw-bold"><span>Total Amount:</span> <span>₹<?php echo number_format($total_price, 2); ?></span></p>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const selectedPayment = document.querySelector('input[name="payment"]:checked').value;
    const totalAmount = <?php echo $total_price; ?>;
    const bookId = <?php echo $book_id; ?>; // Get book_id from PHP

    if(selectedPayment === 'cod') {
        fetch('create_order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                payment_method: 'cod', 
                total_amount: totalAmount, 
                book_id: bookId // Include book_id
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert('Order placed successfully! Pay ₹' + totalAmount.toFixed(2) + ' on delivery.');
                window.location.href = 'order_confirmation.php?order_id=' + data.order_id + '&book_id=' + bookId;
            }
        });
    } else {
        const options = {
            "key": "<?php echo $razorpay_key_id; ?>",
            "amount": totalAmount * 100,
            "currency": "INR",
            "name": "Your Book Store",
            "description": "Order Payment",
            "handler": function (response) {
                fetch('create_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        payment_method: selectedPayment,
                        total_amount: totalAmount,
                        book_id: bookId, // Include book_id
                        razorpay_payment_id: response.razorpay_payment_id
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert('Payment successful! Order confirmed.');
                        window.location.href = 'order_confirmation.php?order_id=' + data.order_id + '&book_id=' + bookId;
                    }
                });
            },
            "prefill": {
                "name": "<?php echo htmlspecialchars($user['username']); ?>",
                "contact": "<?php echo htmlspecialchars($user['mobile']); ?>"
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
     <!-- #region DF-->
    <?php include 'footer.php'; ?>
</body>
</html>
