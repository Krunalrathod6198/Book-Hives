<?php

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "book_hives"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failedd: " . $conn->connect_error);
}
?>
