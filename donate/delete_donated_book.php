<?php
session_start();
$conn = new mysqli("localhost", "root", "", "book_hives");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='user_login.php';</script>";
    exit();
}

if (isset($_GET['book_id'])) {
    $book_id = intval($_GET['book_id']);
    $user_id = $_SESSION['user_id'];
    
    // Verify ownership
    $stmt = $conn->prepare("SELECT id FROM donate_books WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $book_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Delete associated images
        $img_stmt = $conn->prepare("SELECT image_path FROM donate_book_images WHERE book_id = ?");
        $img_stmt->bind_param("i", $book_id);
        $img_stmt->execute();
        $img_result = $img_stmt->get_result();
        
        while ($img_row = $img_result->fetch_assoc()) {
            if (file_exists($img_row['image_path'])) {
                unlink($img_row['image_path']);
            }
        }
        
        // Delete images from database
        $del_img_stmt = $conn->prepare("DELETE FROM donate_book_images WHERE book_id = ?");
        $del_img_stmt->bind_param("i", $book_id);
        $del_img_stmt->execute();
        
        // Delete the book record
        $del_stmt = $conn->prepare("DELETE FROM donate_books WHERE id = ?");
        $del_stmt->bind_param("i", $book_id);
        if ($del_stmt->execute()) {
            echo "<script>alert('Book deleted successfully.'); window.location.href='display_books.php';</script>";
        } else {
            echo "<script>alert('Error deleting book.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Unauthorized action!'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Invalid request!'); window.history.back();</script>";
}

$conn->close();
?>
