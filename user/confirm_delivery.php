<?php
include 'db_connection.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["purchase_id"])) {
    $purchase_id = $_POST["purchase_id"];

    $query = "UPDATE purchases SET order_status = 'Delivered' WHERE purchase_id = ?";
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $purchase_id);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: user_orders.php"); 
            exit();
        } else {
            echo "Error updating order: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conn);
?>
