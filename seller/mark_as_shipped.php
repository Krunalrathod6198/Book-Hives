<?php
include 'db_connection.php';

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $query = "UPDATE purchases SET order_status = 'Shipped' WHERE purchase_id = '$order_id'";
    mysqli_query($conn, $query);
}

header("Location: seller_dashboard.php");
exit;
?>
