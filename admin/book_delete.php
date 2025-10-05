<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "book_hives";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
session_start();

// Check if book_id is provided
if (!isset($_GET['book_id']) || empty($_GET['book_id'])) {
    die("<script>alert('Invalid Book ID'); window.location='seller_books.php';</script>");
}

$book_id = $_GET['book_id'];

// Check if the book has any purchases
$check_query = "SELECT COUNT(*) FROM purchases WHERE book_id = ?";
$check_stmt = $conn->prepare($check_query);
$check_stmt->bind_param("i", $book_id);
$check_stmt->execute();
$check_stmt->bind_result($count);
$check_stmt->fetch();
$check_stmt->close();

if ($count > 0) {
    // Option 1: Prevent deletion if purchases exist
    echo "<script>alert('This book has been purchased and cannot be deleted.'); window.location='seller_books.php';</script>";
} else {
    // Option 2: Proceed with deletion
    $query = "DELETE FROM books WHERE book_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $book_id);

    if ($stmt->execute()) {
        echo "<script>alert('Book deleted successfully!'); window.location='seller_books.php';</script>";
    } else {
        echo "<script>alert('Error deleting book.'); window.location='seller_books.php';</script>";
    }

    $stmt->close();
}

$conn->close();
?>
<script>
    
</script>