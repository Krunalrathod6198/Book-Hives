<?php
require "db_connection.php";
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['book_id']) || empty($_GET['book_id'])) {
    die("Error: Invalid Book ID.");
}

$book_id = intval($_GET['book_id']);

// Check if the book exists
$check_query = "SELECT * FROM books WHERE book_id = ?";
$check_stmt = $conn->prepare($check_query);
$check_stmt->bind_param("i", $book_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    die("Error: Book not found.");
}

$book = $check_result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    // Retrieve and sanitize input
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $mrp = floatval($_POST['mrp']);
    $class_level = trim($_POST['class_level']);
    $category = trim($_POST['category']);
    $subcategory = trim($_POST['subcategory']);
    $page_number = intval($_POST['page_number']);
    $format = trim($_POST['format']);

    // Validate required fields
    if (empty($name) || empty($description) || empty($price) || empty($mrp) || empty($class_level) || empty($category) || empty($subcategory) || empty($format)) {
        die("Error: All fields are required.");
    }

    // Ensure price is not greater than MRP
    if ($price > $mrp) {
        die("Error: Selling price cannot be greater than MRP.");
    }

    // ✅ Secure Update Query using Prepared Statements
    if(isset($_POST['submit'])){
    $update_query = "UPDATE books 
                     SET name = ?, description = ?, price = ?, mrp = ?, class_level = ?, category = ?, subcategory = ?, page_number = ?, format = ? 
                     WHERE book_id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("ssdiissisi", $name, $description, $price, $mrp, $class_level, $category, $subcategory, $page_number, $format, $book_id);

    if ($update_stmt->execute()) {
        echo "<script>alert('Book updated successfully!'); window.location='seller_books.php';</script>";
        exit();
    } else {
        die("Error updating book: " . $update_stmt->error);
    }
}
}

// Fetch existing images
$image_query = "SELECT image_path FROM book_images WHERE book_id = ?";
$image_stmt = $conn->prepare($image_query);
$image_stmt->bind_param("i", $book_id);
$image_stmt->execute();
$image_result = $image_stmt->get_result();

$old_images = [];
while ($row = $image_result->fetch_assoc()) {
    $old_images[] = $row['image_path'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Book</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow-lg rounded-4">
                    <div class="card-body p-5">
                        <h2 class="text-center text-gradient mb-4">📘 Update Book</h2>
                        <form action="" method="POST">
                            <div class="form-floating mb-3">
                                <input type="text" name="name" class="form-control" id="bookName" value="<?php echo htmlspecialchars($book['name']); ?>" required>
                                <label for="bookName">Book Name</label>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea name="description" class="form-control" placeholder="Description" id="description" style="height: 100px"><?php echo htmlspecialchars($book['description']); ?></textarea>
                                <label for="description">Description</label>
                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <div class="form-floating">
                                        <input type="number" name="mrp" class="form-control" id="mrp" value="<?php echo htmlspecialchars($book['mrp']); ?>" required>
                                        <label for="mrp">MRP</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-floating">
                                        <input type="number" name="price" class="form-control" id="price" value="<?php echo htmlspecialchars($book['price']); ?>" required>
                                        <label for="price">Selling Price</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="number" name="page_number" class="form-control" id="pageNumber" value="<?php echo htmlspecialchars($book['page_number']); ?>">
                                <label for="pageNumber">Page Number</label>
                            </div>

                            <div class="form-floating mb-3">
                                <select name="class_level" class="form-select" id="classLevel" required>
                                    <option value="">Select Class Level</option>
                                    <option value="Beginner" <?= $book['class_level'] === "Beginner" ? "selected" : "" ?>>Beginner</option>
                                    <option value="Intermediate" <?= $book['class_level'] === "Intermediate" ? "selected" : "" ?>>Intermediate</option>
                                    <option value="Advanced" <?= $book['class_level'] === "Advanced" ? "selected" : "" ?>>Advanced</option>
                                </select>
                                <label for="classLevel">Class Level</label>
                            </div>

                            <div class="form-floating mb-3">
                                <select name="format" class="form-select" id="format" required>
                                    <option value="Paperback" <?= $book['format'] === "Paperback" ? "selected" : "" ?>>Paperback</option>
                                    <option value="Hardcover" <?= $book['format'] === "Hardcover" ? "selected" : "" ?>>Hardcover</option>
                                    <option value="Ebook" <?= $book['format'] === "Ebook" ? "selected" : "" ?>>Ebook</option>
                                </select>
                                <label for="format">Format</label>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Current Images</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($old_images as $image): ?>
                                        <img src="../images/<?php echo htmlspecialchars($image); ?>" alt="Book Image" class="img-thumbnail rounded shadow" style="width: 100px; height: 100px;">
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <select name="category" class="form-select" id="category" required>
                                    <option value="<?php echo htmlspecialchars($book['category']); ?>" selected><?php echo htmlspecialchars($book['category']); ?></option>
                                    <option value="Programming">Programming</option>
                                    <option value="Data Structures & Algorithms">Data Structures & Algorithms</option>
                                    <option value="Machine Learning & AI">Machine Learning & AI</option>
                                    <option value="Cybersecurity">Cybersecurity</option>
                                    <option value="Operating Systems">Operating Systems</option>
                                    <option value="Computer Networks">Computer Networks</option>
                                    <option value="Database Management">Database Management</option>
                                    <option value="Software Engineering">Software Engineering</option>
                                    <option value="Frontend Development">Frontend Development</option>
                                    <option value="Backend Development">Backend Development</option>
                                    <option value="Cloud Computing">Cloud Computing</option>
                                    <option value="Blockchain & Cryptography">Blockchain & Cryptography</option>
                                    <option value="Competitive Programming">Competitive Programming</option>
                                    <option value="Frameworks">Frameworks</option>
                                    <option value="Design Languages">Design Languages</option>
                                </select>
                                <label for="category">Category</label>
                            </div>

                            <div class="form-floating mb-4">
                                <select name="subcategory" class="form-select" id="subcategory" required>
                                    <option value="<?php echo htmlspecialchars($book['subcategory']); ?>" selected><?php echo htmlspecialchars($book['subcategory']); ?></option>
                                </select>
                                <label for="subcategory">Subcategory</label>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="submit" name="submit" class="btn btn-primary px-4 py-2 shadow-sm">Update Book</button>
                                <a href="seller_books.php" class="btn btn-outline-secondary">← Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Smooth Subcategory Dropdown JS -->
    <script>
        const subcategories = {
            "Programming": ["C", "C++", "Java", "Python", "JavaScript", "PHP", "Swift", "Kotlin"],
            "Machine Learning & AI": ["Deep Learning", "Neural Networks", "NLP", "Computer Vision"],
            "Cybersecurity": ["Ethical Hacking", "Cryptography", "Network Security"],
            "Frontend Development": ["HTML", "CSS", "JavaScript", "React", "Vue.js", "Angular", "Svelte"],
            "Backend Development": ["Node.js", "Django", "Flask", "Spring Boot", "Ruby on Rails", "Laravel", "ASP.NET", "Express.js"],
            "Database Management": ["SQL", "NoSQL", "MongoDB", "PostgreSQL"],
            "Frameworks": ["Bootstrap", "Tailwind CSS", "Material UI", "Foundation"],
            "Design Languages": ["UI/UX", "Figma", "Adobe XD", "Sketch"]
        };

        document.getElementById("category").addEventListener("change", function () {
            const subDropdown = document.getElementById("subcategory");
            subDropdown.innerHTML = "<option value=''>Select Subcategory</option>";
            const selected = this.value;
            if (subcategories[selected]) {
                subcategories[selected].forEach(sub => {
                    const opt = document.createElement("option");
                    opt.value = sub;
                    opt.textContent = sub;
                    subDropdown.appendChild(opt);
                });
            } else {
                const opt = document.createElement("option");
                opt.value = "None";
                opt.textContent = "No Subcategory Available";
                subDropdown.appendChild(opt);
            }
        });
    </script>
</body>
</html>
