<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("<div class='alert alert-danger text-center'>Please log in to view your orders.</div>");
}

$user_id = $_SESSION['user_id'];

$query = "SELECT purchases.*, books.name, purchases.quantity, purchases.total, purchases.addres, 
                 purchases.order_status, book_images.image_path 
          FROM purchases 
          JOIN books ON purchases.book_id = books.book_id 
          LEFT JOIN book_images ON books.book_id = book_images.book_id 
          WHERE purchases.user_id = ?";

$stmt = mysqli_prepare($conn, $query);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $orders = mysqli_stmt_get_result($stmt);
} else {
    die("<div class='alert alert-danger text-center'>Query failed: " . mysqli_error($conn) . "</div>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
    body { background-color: #f8f9fa; }
    .order-card { 
        border-radius: 10px; 
        overflow: hidden; 
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out; 
        cursor: pointer; 
        animation: fadeIn 0.8s ease-in-out;
    }
    .order-card:hover { 
        transform: scale(1.05); 
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2); 
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .order-img {
        width: 120px; 
        height: 120px; 
        object-fit: contain; 
        border-radius: 10px;
        background-color: white; 
        padding: 5px;
        transition: transform 0.3s ease-in-out;
    }
    .order-card:hover .order-img {
        transform: rotate(3deg) scale(1.1);
    }
</style>

</head>
<body>
    <?php require 'navbaar.php'; ?>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Your Orders</h2>
        <div class="row">
            <?php if (mysqli_num_rows($orders) > 0): ?>
                <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                    <div class="col-lg-6 col-md-12 mb-4">
                        <div class="card shadow-sm order-card d-flex flex-row" onclick="showOrderDetails(<?= htmlspecialchars(json_encode($order), ENT_QUOTES, 'UTF-8'); ?>)">
                            <div class="col-md-5">
                                <img src="../images/<?= htmlspecialchars($order['image_path']); ?>" alt="<?= htmlspecialchars($order['name']); ?>" class="order-img">
                            </div>
                            <div class="col-md-7 p-3 d-flex flex-column justify-content-between">
                                <h5 class="order-title"> <?= htmlspecialchars($order['name']); ?> </h5>
                                <p class="order-date">Purchase Date: <?= htmlspecialchars($order['purchase_date']); ?></p>
                                <p class="order-total">Total Amount: ₹<?= htmlspecialchars($order['total']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-muted">No orders found.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderDetailsLabel">Order Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5">
                            <img id="modalImage" src="" class="img-fluid rounded" alt="Book Image">
                        </div>
                        <div class="col-md-7">
                            <h5 id="modalBookName"></h5>
                            <p><strong>Quantity:</strong> <span id="modalQuantity"></span></p>
                            <p><strong>Total Amount:</strong> ₹<span id="modalTotal"></span></p>
                            <p><strong>Shipping Address:</strong> <span id="modalAddress"></span></p>
                            <p><strong>Purchase Date:</strong> <span id="modalDate"></span></p>
                            <p><strong>Status:</strong> <span id="modalStatus"></span></p>
                            <div id="modalOrderActions"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
    function showOrderDetails(order) {
        document.getElementById("modalImage").src = "../images/" + order.image_path;
        document.getElementById("modalBookName").innerText = order.name;
        document.getElementById("modalQuantity").innerText = order.quantity;
        document.getElementById("modalTotal").innerText = order.total;
        document.getElementById("modalAddress").innerText = order.addres;
        document.getElementById("modalDate").innerText = order.purchase_date;

        let statusHtml = "";
        if (order.order_status === "Pending") {
            statusHtml = `<span class="badge bg-warning text-dark">Pending</span>`;
        } else if (order.order_status === "Shipped") {
            statusHtml = `<span class="badge bg-primary">Shipped</span>`;
        } else if (order.order_status === "Delivered") {
            statusHtml = `<span class="badge bg-success">Delivered</span>`;
        } else if (order.order_status === "Canceled") {
            statusHtml = `<span class="badge bg-danger">Canceled</span>`;
        }
        document.getElementById("modalStatus").innerHTML = statusHtml;

        let actionsDiv = document.getElementById("modalOrderActions");
        actionsDiv.innerHTML = "";

        if (order.order_status === "Pending") {
            actionsDiv.innerHTML = `
                <button type="button" class="btn btn-outline-danger w-100 mt-2" onclick="cancelOrder(${order.purchase_id})">
                    Cancel Order
                </button>`;
        }

        new bootstrap.Modal(document.getElementById('orderDetailsModal')).show();
    }

    function cancelOrder(purchaseId) {
        if (confirm("Are you sure you want to cancel this order?")) {
            fetch('cancel_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `purchase_id=${purchaseId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    alert("Order has been canceled.");
                    location.reload();
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(error => console.error("Error:", error));
        }
    }
</script>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
