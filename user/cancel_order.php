<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['purchase_id'])) {
    $purchase_id = $_POST['purchase_id'];

    $query = "UPDATE purchases SET order_status = 'Canceled' WHERE purchase_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $purchase_id, $_SESSION['user_id']);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: user_orders.php?msg=Order Canceled");
    } else {
        header("Location: user_orders.php?error=Something went wrong");
    }
}
?>
