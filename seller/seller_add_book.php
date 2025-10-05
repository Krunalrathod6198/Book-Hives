<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Books</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #a8edea, #fed6e3);
            min-height: 100vh;
        }

        h2 {
            font-weight: 600;
        }

        .book-entry {
            animation: fadeIn 0.5s ease-in-out;
            border-left: 5px solid #0d6efd;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-control, .form-select {
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
        }

        .btn-primary, .btn-secondary, .btn-outline-dark {
            font-weight: 600;
        }

        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-secondary {
            background-color: #6c757d;
        }

        .btn-outline-dark:hover {
            background-color: #343a40;
            color: #fff;
        }

        .container {
            max-width: 850px;
        }

        .custom-card {
            background-color: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="custom-card">
        <h2 class="text-center text-primary mb-4">📚 Add New Books</h2>
        <form action="process_books.php" method="POST" enctype="multipart/form-data">
            <div id="book-container">
                <div class="book-entry p-3 rounded bg-white mb-4">
                    <input type="text" name="book_name[]" class="form-control mb-3" placeholder="Book Name" required>
                    <textarea name="description[]" class="form-control mb-3" placeholder="Description" required></textarea>
                    <input type="number" name="mrp[]" class="form-control mb-3" placeholder="MRP" required>
                    <input type="number" name="price[]" class="form-control mb-3" placeholder="Price" required>
                    <input type="number" name="page_number[]" class="form-control mb-3" placeholder="Number of Pages">
                    <input type="file" name="images[][file]" class="form-control mb-3" multiple required>

                    <select name="format[]" class="form-select mb-3" required>
                        <option value="">Select Format</option>
                        <option value="Paperback">Paperback</option>
                        <option value="Hardcover">Hardcover</option>
                        <option value="E-book">E-book</option>
                    </select>

                    <select name="category[]" class="form-select mb-3 category-select" required onchange="toggleSubcategories(this)">
                        <option value="">Select Category</option>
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

                    <select name="subcategory[]" class="form-select mb-3 subcategory-select">
                        <option value="">Select Subcategory</option>
                    </select>

                    <select name="class_level[]" class="form-select mb-3" required>
                        <option value="">Language Level</option>
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-secondary" onclick="addBookEntry()">➕ Add Another Book</button>
                <button type="submit" class="btn btn-primary">📤 Submit</button>
            </div>

            <div class="mt-4 text-center">
                <a href="seller_dashboard.php" class="btn btn-outline-dark">⬅ Back to Dashboard</a>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleSubcategories(selectElement) {
        const subcategoryDropdown = selectElement.parentElement.querySelector(".subcategory-select");
        const selectedCategory = selectElement.value;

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

        subcategoryDropdown.innerHTML = '<option value="">Select Subcategory</option>';
        if (subcategories[selectedCategory]) {
            subcategories[selectedCategory].forEach(subcat => {
                let option = document.createElement("option");
                option.value = subcat;
                option.textContent = subcat;
                subcategoryDropdown.appendChild(option);
            });
        } else {
            let option = document.createElement("option");
            option.value = "None";
            option.textContent = "No Subcategory Available";
            subcategoryDropdown.appendChild(option);
        }
    }

    function addBookEntry() {
        const bookContainer = document.getElementById("book-container");
        const bookEntry = bookContainer.querySelector(".book-entry");
        const clone = bookEntry.cloneNode(true);
        clone.querySelectorAll("input, textarea, select").forEach(input => input.value = "");
        bookContainer.appendChild(clone);
    }
</script>
</body>
</html>
