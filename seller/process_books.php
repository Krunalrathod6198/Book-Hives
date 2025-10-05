<?php
require "db_connection.php";
session_start();

if (!isset($_SESSION['seller_id'])) {
    die("Unauthorized access. Please log in as a seller.");
}

$seller_id = $_SESSION['seller_id'];

if (isset($_POST['book_name']) && is_array($_POST['book_name'])) {
    for ($i = 0; $i < count($_POST['book_name']); $i++) {
        $book_name = $_POST['book_name'][$i];
        $description = $_POST['description'][$i];
        $mrp = $_POST['mrp'][$i];
        $price = $_POST['price'][$i];
        $class_level = $_POST['class_level'][$i];
        $category = $_POST['category'][$i];
        $subcategory = $_POST['subcategory'][$i];
        $format = $_POST['format'][$i]; // New field
        $page_number = isset($_POST['page_number'][$i]) ? $_POST['page_number'][$i] : 0; // Default to 0 if not set

        // ✅ Prepare SQL for inserting book details with format and page number
        $insert = $conn->prepare("INSERT INTO books (name, description, mrp, price, seller_id, class_level, category, subcategory, format, page_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($insert === false) {
            die("Error preparing book statement: " . $conn->error);
        }

        $insert->bind_param("ssdiissssi", $book_name, $description, $mrp, $price, $seller_id, $class_level, $category, $subcategory,$format,$page_number);
        $insert->execute();

        if ($insert->error) {
            echo "Error inserting book: " . $insert->error . "<br>";
            continue;
        }

        $book_id = $insert->insert_id; // Get inserted book ID

        // ✅ Check if images are uploaded
        if (isset($_FILES['images']['name'][$i]) && is_array($_FILES['images']['name'][$i])) {
            foreach ($_FILES['images']['name'][$i] as $key => $image_name) {
                if (!empty($image_name) && $_FILES['images']['error'][$i][$key] === UPLOAD_ERR_OK) {
                    $tmp_name = $_FILES['images']['tmp_name'][$i][$key];

                    // ✅ Ensure images folder exists
                    $targetDir = "../images/";
                    if (!is_dir($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }

                    // ✅ Generate a unique file name
                    $uniqueName = time() . "_" . rand(1000, 9999) . "_" . basename($image_name);
                    $targetFile = $targetDir . $uniqueName;

                    // ✅ Move file and check for errors
                    if (move_uploaded_file($tmp_name, $targetFile)) {
                        // ✅ Insert image into database
                        $insertImage = $conn->prepare("INSERT INTO book_images (book_id, image_path) VALUES (?, ?)");
                        if ($insertImage === false) {
                            die("Error preparing image statement: " . $conn->error);
                        }

                        $insertImage->bind_param("is", $book_id, $uniqueName);
                        $insertImage->execute();

                        if ($insertImage->error) {
                            echo "Error inserting image: " . $insertImage->error . "<br>";
                        }
                    } else {
                        echo "Failed to upload image: " . $image_name . "<br>";
                    }
                } else {
                    echo "File upload error for " . $image_name . ": " . $_FILES['images']['error'][$i][$key] . "<br>";
                }
            }
        } else {
            echo "No images found for book: " . $book_name . "<br>";
        }
    }

    header("Location: seller_dashboard.php");
    exit();
} else {
    echo "No books were submitted. Please go back and fill out the form.";
}

$conn->close();
?>
