<?php
require "db_connection.php";
session_start();

if (!isset($_SESSION['seller_id'])) {
    echo json_encode(["success" => false, "error" => "Unauthorized access"]);
    exit;
}


if (!isset($_POST['book_id']) || !isset($_POST['status'])) {
    echo json_encode(["success" => false, "error" => "Missing parameters"]);
    exit;
}

$seller_id = $_SESSION['seller_id'];
$book_id = intval($_POST['book_id']); 
$current_status = intval($_POST['status']); 

$new_status = ($current_status == 1) ? 0 : 1;

$query = "UPDATE books SET availability = ? WHERE book_id = ? AND seller_id = ?";
$updt = $conn->prepare($query);
$updt->bind_param("iii", $new_status, $book_id, $seller_id);

if ($updt->execute()) {
    echo json_encode(["success" => true, "new_status" => $new_status]);
} else {
    echo json_encode(["success" => false, "error" => "Database update failed"]);
}

$updt->close();
$conn->close();
?>
