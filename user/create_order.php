<?php
session_start();
include 'db_connection.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION['user_id'];
$total_amount = $data['total_amount'];
$payment_method = $data['payment_method'];
$order_id = "ORD" . time() . rand(1000, 9999);

$status = ($payment_method === 'cod') ? 'pending' : 'completed';
$payment_id = isset($data['razorpay_payment_id']) ? $data['razorpay_payment_id'] : NULL;

$query = "INSERT INTO orders (user_id, total_amount, order_id, status, payment_id) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "idsss", $user_id, $total_amount, $order_id, $status, $payment_id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    echo json_encode(['status' => 'success', 'order_id' => $order_id]);
} 
else
{
    echo json_encode(['status' => 'error', 'message' => 'Order creation failed']);
}
?>
