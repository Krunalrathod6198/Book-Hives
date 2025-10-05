
<?php
session_start();
include('db_connection.php'); // if you have a database config file

if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login page
    header("Location: user_login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Check if user has an active subscription
$subscriptionCheck = $conn->prepare("SELECT * FROM subscriptions WHERE user_id = ? AND end_date >= CURDATE() AND status = 'active'");
$subscriptionCheck->bind_param("i", $userId);
$subscriptionCheck->execute();
$result = $subscriptionCheck->get_result();

if ($result->num_rows === 0) {
    // If no active subscription found
    echo "<script>alert('You need an active subscription to access this page.'); window.location.href = 'subscription.php';</script>";
    exit();
}


include('db_connection.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Check if user has an active subscription
$stmt = $conn->prepare("SELECT * FROM subscriptions WHERE user_id = ? AND status = 'active' AND end_date >= CURDATE()");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Already subscribed
    echo "<script>
        alert('You already have an active subscription!');
        window.location.href = 'book_explorer.php';
    </script>";
    exit();
}

