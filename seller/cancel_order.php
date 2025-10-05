<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id']) || !isset($_POST['purchase_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized or incomplete request']);
    exit;
}

$user_id = $_SESSION['user_id'];
$purchase_id = intval($_POST['purchase_id']);

$query = "UPDATE purchases SET order_status = 'Canceled' WHERE purchase_id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ii", $purchase_id, $user_id);
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to cancel order']);
    }
    mysqli_stmt_close($stmt);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to prepare query']);
}

mysqli_close($conn);
?>
