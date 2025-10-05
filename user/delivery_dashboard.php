<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

// Fetch only "Shipped" orders
$query = "SELECT * FROM purchases 
          JOIN books ON purchases.book_id = books.book_id 
          WHERE order_status = 'Shipped' 
          ORDER BY purchase_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delivery Dashboard - Shipped Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f8ff;
            font-family: 'Segoe UI', sans-serif;
            padding-top: 60px;
        }
        .dashboard-card {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-in-out;
        }
        .status-btn {
            min-width: 140px;
        }
        .table thead {
            background: #1976d2;
            color: white;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="container">
    <div class="dashboard-card">
        <h3 class="mb-4 text-primary text-center">📦 Orders Ready for Delivery</h3>
        <?php if (mysqli_num_rows($result) > 0): ?>
        <table class="table table-hover table-bordered align-middle text-center">
            <thead>
                <tr>
                    <th>📘 Book</th>
                    <th>📅 Date</th>
                    <th>🚚 Current Status</th>
                    <th>✅ Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($order['name']) ?></td>
                    <td><?= date('d M Y', strtotime($order['purchase_date'])) ?></td>
                    <td><span class="badge bg-info"><?= $order['order_status'] ?></span></td>
                    <td>
                        <button onclick="updateStatus(<?= $order['purchase_id'] ?>, 'Delivered')" class="btn btn-success status-btn">Mark as Delivered</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="alert alert-info text-center">No shipped orders available for delivery.</div>
        <?php endif; ?>
        <div class="text-center mt-4">
    <a href="index.php" class="btn btn-secondary">
        ⬅️ Back to Home
    </a>
</div>

    </div>
</div>

<script>
function updateStatus(id, status) {
    if (confirm(`Are you sure you want to mark this order as ${status}?`)) {
        fetch("delivery_status.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `id=${id}&status=${status}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                alert("Status updated successfully!");
                location.reload();
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(err => {
            alert("Something went wrong.");
            console.error(err);
        });
    }
}
</script>

</body>
</html>
