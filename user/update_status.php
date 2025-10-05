<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['seller_id'])) {
    die("Unauthorized access.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['purchase_id'], $_POST['order_status'])) {
    $purchase_id = $_POST['purchase_id'];
    $order_status = $_POST['order_status'];
    $query = "UPDATE purchases SET order_status = ? WHERE purchase_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $order_status, $purchase_id);
    $stmt->execute();
    header("Location: seller_dashboard.php?status=updated");
}
?>