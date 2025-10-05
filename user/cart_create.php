<?php
include('db_connection.php');
session_start();

$cart_books = $_SESSION['cart_books'] ?? [];
$total_price = $_SESSION['total_price'] ?? 0;

if (empty($cart_books)) {
    echo "<p>No order found.</p>";
    exit;
}

$user = $_SESSION['user_id'];
$order_id = $_GET['order_id'];
$status = $_GET['order_status'];
$payment_id = $_GET['payment_id'];

// Fetch user details
$query = "SELECT * FROM users WHERE user_id = '$user'";
$result = mysqli_query($conn, $query);
$user_data = mysqli_fetch_assoc($result);
$address = $user_data['address'] ?? '';
$mobile = $user_data['mobile'];
$name=$user_data['username'];

// Insert into `orders` table
$insert = "INSERT INTO orders VALUES ('', '$user', '$total_price', '$order_id', '$status', '$payment_id', NOW())";
mysqli_query($conn, $insert);

// Insert books into `purchases` table
foreach ($cart_books as $book) {
    $book_id = $book['id'];
    $quantity = $book['quantity'];
    $book_total = $book['total'];

    $insert_query = "INSERT INTO purchases 
        (user_id, book_id, quantity, addres, total, purchase_date, order_status) 
        VALUES ('$user', '$book_id', '$quantity', '$address', '$book_total', NOW(), '$status')";

    mysqli_query($conn, $insert_query);
}

// Store invoice details in `$_SESSION`
$_SESSION['invoice_details'] = [
    'order_id' => $order_id,
    'user_id' => $user,
    'address' => $address,
    'mobile' => $mobile,
    'total_price' => $total_price,
    'order_status' => $status,
    'payment_id' => $payment_id,
    'books' => $cart_books
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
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
        .confirmation-card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #27ae60;
            margin-bottom: 25px;
        }
        .success-icon {
            color: #27ae60;
            font-size: 3rem;
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-home {
            width: 100%;
            background: #e67e22;
            border: none;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-home:hover {
            background: #d35400;
        }
</style>
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-success text-center">
            <i class="fas fa-check-circle fa-3x"></i>
            <h4>Thank You, <?= htmlspecialchars($name); ?>!</h4>
            <p>Your order has been placed successfully.</p>
        </div>

        <p><strong>Order ID:</strong> <?= htmlspecialchars($order_id); ?></p>
        <p><strong>Delivery Address:</strong> <?= htmlspecialchars($address); ?></p>
        <p><strong>Mobile:</strong> <?= htmlspecialchars($mobile); ?></p>
        <p><strong>Total Price:</strong> ₹<?= number_format($total_price, 2); ?></p>
        <p><strong>Payment Status:</strong> <?= ucfirst(htmlspecialchars($status)); ?></p>
        
        <?php if ($status == 'completed'): ?>
            <p><strong>Payment ID:</strong> <?= htmlspecialchars($payment_id); ?></p>
        <?php endif; ?>

        <!-- Invoice Download Button -->
        <a href="cart_invoice.php" class="btn btn-primary w-100 mt-2">
            <i class="fas fa-file-download"></i> Download Invoice
        </a>

        <a href="index.php" class="btn btn-warning w-100 mt-2">Back to Home</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
