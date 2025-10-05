<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) 
{
    header("Location: user_login.php");
    exit;
    
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'];

// Fetch user details
$query = "SELECT username, mobile, address FROM users WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Fetch order details
$order_query = "SELECT total_amount, status, payment_id FROM orders WHERE order_id = ? AND user_id = ?";
$order_stmt = mysqli_prepare($conn, $order_query);
mysqli_stmt_bind_param($order_stmt, "si", $order_id, $user_id);
mysqli_stmt_execute($order_stmt);
$order_result = mysqli_stmt_get_result($order_stmt);
$order = mysqli_fetch_assoc($order_result);

if (!$user || !$order) {
    echo "<p>Order or user details not found.</p>";
    exit;
}

$qn=$_SESSION['quantity'];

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
    <div class="container">
        <div class="header">Order Confirmation</div>

        <div class="confirmation-card">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h5 class="text-center">Thank You, <?php echo htmlspecialchars($user['username']); ?>!</h5>
            <p class="text-center">Your order has been placed successfully.</p>

            <p><strong>Order ID:</strong> <span><?php echo $order_id; ?></span></p>
            <p><strong>Book Quantity:</strong> <span><?php echo $qn; ?></span></p>
            <p><strong>Total Amount:</strong> <span>₹<?php echo number_format($order['total_amount'], 2); ?></span></p>
            <p><strong>Delivery Address:</strong> <span><?php echo htmlspecialchars($user['address']); ?></span></p>
            <p><strong>Mobile:</strong> <span><?php echo htmlspecialchars($user['mobile']); ?></span></p>
            <p><strong>Payment Status:</strong> <span><?php echo ucfirst($order['status']); ?></span></p>

            <?php if ($order['status'] === 'completed'): ?>
                <p><strong>Payment ID:</strong> <span><?php echo $order['payment_id']; ?></span></p>
            <?php endif; ?>
        </div>

        <a href="index.php" class="btn btn-home">Back to Home</a>

        <!-- Download Invoice Button -->
        <a href="download_invoice.php?order_id=<?php echo $order_id; ?>" class="btn btn-primary w-100 mt-2">
            <i class="fas fa-file-download"></i> Download Invoice
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$book_id = $_GET['book_id'];
$addres = $user['address'];
$qunitity = $qn;
$total = number_format($order['total_amount']) ;


$query = "insert into purchases values('','$user_id','$book_id','$qunitity','$addres','$total',current_timestamp(),'Pending')";
mysqli_query($conn, $query);

?>
