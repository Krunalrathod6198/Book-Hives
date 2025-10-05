<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit;
}

$seller_id = $_SESSION['seller_id'];

// Main orders query with quantity
$query = "SELECT purchases.purchase_id, purchases.purchase_date, purchases.order_status, purchases.quantity, 
                 books.name, books.price, book_images.image_path, users.username AS buyer_name, 
                 users.mobile AS buyer_mobile, users.address AS buyer_address 
          FROM purchases
          JOIN books ON purchases.book_id = books.book_id
          LEFT JOIN book_images ON books.book_id = book_images.book_id
          JOIN users ON purchases.user_id = users.user_id
          WHERE books.seller_id = '$seller_id'
          ORDER BY purchases.purchase_date DESC";
         
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

// Seller info query
$seller_query = "SELECT sellername FROM sellers WHERE seller_id = '$seller_id'";
$seller_result = mysqli_query($conn, $seller_query);

if ($seller_result && mysqli_num_rows($seller_result) > 0) {
    $seller = mysqli_fetch_assoc($seller_result);
    $seller_name = $seller['sellername'];
} else {
    $seller_name = "Seller"; 
}

// Calculate total sales (accounting for quantity)
$sales_query = "SELECT SUM(books.price * purchases.quantity) as total_sales 
                FROM purchases 
                JOIN books ON purchases.book_id = books.book_id 
                WHERE books.seller_id = '$seller_id' 
                AND purchases.order_status = 'Delivered'";
$sales_result = mysqli_query($conn, $sales_query);
$total_sales = mysqli_fetch_assoc($sales_result)['total_sales'] ?? 0;

// Calculate total items sold
$total_items_query = "SELECT SUM(purchases.quantity) as total_items 
                     FROM purchases 
                     JOIN books ON purchases.book_id = books.book_id 
                     WHERE books.seller_id = '$seller_id' 
                     AND purchases.order_status = 'Delivered'";
$total_items_result = mysqli_query($conn, $total_items_query);
$total_items = mysqli_fetch_assoc($total_items_result)['total_items'] ?? 0;

// Get count of orders by status
$pending_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM purchases JOIN books ON purchases.book_id = books.book_id WHERE books.seller_id = '$seller_id' AND purchases.order_status = 'Pending'"));
$shipped_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM purchases JOIN books ON purchases.book_id = books.book_id WHERE books.seller_id = '$seller_id' AND purchases.order_status = 'Shipped'"));
$delivered_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM purchases JOIN books ON purchases.book_id = books.book_id WHERE books.seller_id = '$seller_id' AND purchases.order_status = 'Delivered'"));
$cancelled_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM purchases JOIN books ON purchases.book_id = books.book_id WHERE books.seller_id = '$seller_id' AND purchases.order_status = 'Canceled'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard | BookHives</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            --hover-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--hover-shadow);
            transition: all 0.3s ease;
        }
        .status-badge {
            font-size: 0.85rem;
            padding: 0.35em 0.65em;
        }
        .seller-header {
            background: var(--primary-gradient);
            border-radius: 15px;
        }
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        .action-btn {
            min-width: 140px;
        }
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        .book-img {
            width: 60px; 
            height: 80px; 
            object-fit: cover;
            border-radius: 4px;
        }
        .seller-profile {
            background-color: rgba(255,255,255,0.1);
            backdrop-filter: blur(5px);
            border-radius: 10px;
        }
        .address-tooltip {
            cursor: pointer;
        }
    </style>
</head>
<body class="bg-light">
    <?php require 'navbaar.php'; ?>

    <div class="container py-5">
        <!-- Dashboard Header -->
        <div class="seller-header text-white p-4 mb-5 shadow position-relative overflow-hidden">
            <div class="position-absolute top-0 end-0 opacity-10" style="font-size: 8rem;">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="row align-items-center position-relative">
                <div class="col-md-8">
                    <h1 class="h2 mb-1"><i class="fas fa-store me-2"></i>Seller Dashboard</h1>
                    <p class="mb-0">Manage your book orders and inventory</p>
                </div>
                <div class="col-md-4">
                    <div class="seller-profile p-3">
                        <h3 class="h5 mb-1">👋 Welcome, <?php echo htmlspecialchars($seller_name); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4 g-4">
            <div class="col-md-3">
                <div class="card stat-card border-primary border-2 h-100 shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="text-primary"><i class="fas fa-clock me-2"></i>Pending</h5>
                        <h3 class="mb-0"><?php echo $pending_count; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-info border-2 h-100 shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="text-info"><i class="fas fa-truck me-2"></i>Shipped</h5>
                        <h3 class="mb-0"><?php echo $shipped_count; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-success border-2 h-100 shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="text-success"><i class="fas fa-check-circle me-2"></i>Delivered</h5>
                        <h3 class="mb-0"><?php echo $delivered_count; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-danger border-2 h-100 shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="text-danger"><i class="fas fa-times-circle me-2"></i>Cancelled</h5>
                        <h3 class="mb-0"><?php echo $cancelled_count; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales Summary -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <h5 class="mb-0"><i class="fas fa-chart-line text-primary me-2"></i>Sales Summary</h5>
                            </div>
                            <div class="col-md-4 text-center">
                                <h4 class="mb-0 text-success">Total Sales: ₹<?php echo number_format($total_sales, 2); ?></h4>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <h4 class="mb-0 text-info">Total Books Sold: <?php echo $total_items; ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card shadow border-0 mb-5">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list-alt me-2"></i>Recent Orders</h5>
                <div>
                   
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">Book</th>
                                <th>Details</th>
                                <th>Buyer Info</th>
                                <th class="text-center">Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if (mysqli_num_rows($result) > 0) {
                                while ($order = mysqli_fetch_assoc($result)) { 
                                    $book_image = !empty($order['image_path']) ? "../images/" . htmlspecialchars($order['image_path']) : '../images/default_book.jpg';
                            ?>
                                <tr class="order-card">
                                    <td class="text-center">
                                        <img src="<?php echo $book_image; ?>" 
                                             class="book-img img-thumbnail"
                                             alt="Book cover">
                                    </td>
                                    <td>
                                        <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($order['name']); ?></h6>
                                        <small class="text-muted">Order #<?php echo $order['purchase_id']; ?></small>
                                        <div class="mt-1">
                                            <span class="badge bg-light text-dark">₹<?php echo number_format($order['price'], 2); ?> each</span>
                                            <span class="badge bg-info text-white">Qty: <?php echo $order['quantity']; ?></span>
                                            <span class="badge bg-success text-white">Total: ₹<?php echo number_format($order['price'] * $order['quantity'], 2); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold"><?php echo htmlspecialchars($order['buyer_name']); ?></span>
                                            <small class="text-muted"><i class="fas fa-phone-alt me-1"></i> <?php echo htmlspecialchars($order['buyer_mobile']); ?></small>
                                            <small class="text-truncate address-tooltip text-muted" 
                                                   style="max-width: 200px;" 
                                                   data-bs-toggle="tooltip" 
                                                   title="<?php echo htmlspecialchars($order['buyer_address']); ?>">
                                                <i class="fas fa-map-marker-alt me-1"></i> <?php echo htmlspecialchars($order['buyer_address']); ?>
                                            </small>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <?php echo date('M d, Y', strtotime($order['purchase_date'])); ?>
                                        <br>
                                        <small class="text-muted"><?php echo date('h:i A', strtotime($order['purchase_date'])); ?></small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge status-badge <?php echo ($order['order_status'] == 'Pending') ? 'bg-warning' : (($order['order_status'] == 'Shipped') ? 'bg-info' : (($order['order_status'] == 'Delivered') ? 'bg-success' : 'bg-danger')); ?>">
                                            <i class="fas <?php 
                                                echo ($order['order_status'] == 'Pending') ? 'fa-clock' : 
                                                     (($order['order_status'] == 'Shipped') ? 'fa-truck' : 
                                                     (($order['order_status'] == 'Delivered') ? 'fa-check-circle' : 'fa-times-circle'));
                                            ?> me-1"></i>
                                            <?php echo $order['order_status']; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($order['order_status'] == 'Pending') { ?>
                                            <a href="mark_as_shipped.php?order_id=<?php echo $order['purchase_id']; ?>" 
                                               class="btn btn-sm btn-warning action-btn">
                                               <i class="fas fa-truck me-1"></i> Mark Shipped
                                            </a>
                                        <?php } else if ($order['order_status'] == 'Shipped') { ?>
                                            <button class="btn btn-sm btn-success action-btn" disabled>
                                                <i class="fas fa-check-circle me-1"></i> Shipped
                                            </button>
                                        <?php } else { ?>
                                            <span class="text-muted">Completed</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php 
                                }
                            } else { 
                            ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                        <h4 class="text-muted">No Orders Found</h4>
                                        <p class="text-muted">You haven't received any orders yet.</p>
                                        <a href="seller_add_book.php" class="btn btn-primary mt-2">
                                            <i class="fas fa-plus-circle me-1"></i> Add New Books
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="card-footer bg-white border-0 py-3">
               
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Add animation to stat cards on page load
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = 1;
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>