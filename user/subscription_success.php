<?php
session_start();
include('db_connection.php');

if (!isset($_SESSION['user_id'])) {
    echo "Unauthorized";
    exit();
}

$user_id = $_SESSION['user_id'];
$payment_id = $_POST['payment_id'];
$amount = $_POST['amount'];
$days = $_POST['days'];
$status = 'active';
$start_date = date('Y-m-d');
$end_date = date('Y-m-d', strtotime("+$days days"));
$created_at = date('Y-m-d H:i:s');

$sql = "INSERT INTO subscriptions (user_id, status, start_date, end_date, created_at) 
        VALUES ('$user_id', '$status', '$start_date', '$end_date',now())";

if (mysqli_query($conn, $sql)) {
    echo "success";
} else {
    echo "Database Error: " . mysqli_error($conn);
}
?>
