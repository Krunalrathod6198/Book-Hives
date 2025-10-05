<?php
include('navbaar.php');

$apiKey = 'AIzaSyCxQrDfCetOf4ucJNl1__L2A3JeGAs60tM';

try {
    if (isset($_GET['search'])) {
        $query = urlencode($_GET['search']);
        $category = isset($_GET['category']) ? urlencode($_GET['category']) : '';
        $maxResults = 10;

        $apiUrl = "https://www.googleapis.com/books/v1/volumes?q=$query";

        if (!empty($category)) {
            $apiUrl .= "+subject:$category";
        }

        $apiUrl .= "&maxResults=$maxResults&key=$apiKey";


        $response = @file_get_contents($apiUrl);
        if ($response === false) {
            throw new Exception("Failed to fetch data from API");
        }
        $books = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON response from API");
        }
    } else {
        $defaultApiUrl = "https://www.googleapis.com/books/v1/volumes?q=harry&maxResults=10&key=$apiKey";
        $defaultResponse = @file_get_contents($defaultApiUrl);
        if ($defaultResponse === false) {
            throw new Exception("Failed to fetch default data from API");
        }
        $books = json_decode($defaultResponse, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON response from API");
        }
    }
} catch (Exception $e) {
    $errorMessage = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <br>
    <br>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books Explorer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px 0;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 2rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            animation: fadeInDown 1s ease-out;
        }

        .search-form {
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: flex;
            gap: 15px;
            align-items: center;
            backdrop-filter: blur(5px);
            animation: slideIn 0.8s ease-out;
        }

        .search-form input,
        .search-form select {
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            background: #f8f9fa;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .search-form input:focus,
        .search-form select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.3);
            transform: scale(1.02);
        }

        .search-form button {
            background: #3498db;
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .search-form button:hover {
            background: #2980b9;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .search-form button::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            left: -100%;
            top: 0;
            animation: shine 2s infinite;
        }

        .book-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            animation: cardFadeIn 0.5s ease-out forwards;
            animation-delay: calc(var(--i) * 0.1s);
            opacity: 0;
        }

        .book-card:hover {
            transform: translateY(-10px) rotate(1deg);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .book-card img {
            width: 120px;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin: 0 auto;
            display: block;
            transition: transform 0.3s ease;
        }

        .book-card:hover img {
            transform: scale(1.1) rotate(-2deg);
        }

        .book-card h3 {
            color: #2c3e50;
            font-size: 1.2rem;
            margin: 15px 0 10px;
            height: 3.6rem;
            overflow: hidden;
            transition: color 0.3s ease;
        }

        .book-card:hover h3 {
            color: #3498db;
        }

        .book-card p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .book-card .btn {
            background: linear-gradient(45deg, #e74c3c, #e67e22);
            border: none;
            border-radius: 20px;
            padding: 8px 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .book-card .btn:hover {
            transform: scale(1.1) translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }

        .book-card .btn::after {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: rgba(255, 255, 255, 0.2);
            left: -150%;
            top: -50%;
            animation: shine 1.5s infinite;
        }

        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            animation: modalPop 0.3s ease-out;
        }

        .modal-header {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            border-radius: 15px 15px 0 0;
        }

        .modal-body img {
            max-width: 200px;
            margin: 0 auto 15px;
            display: block;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .modal-body img:hover {
            transform: scale(1.05) rotate(2deg);
        }

        .no-results {
            text-align: center;
            color: #666;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.8s ease-out;
        }

        .no-results i {
            animation: bounce 2s infinite;
        }

        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes cardFadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shine {
            0% {
                left: -150%;
            }

            20% {
                left: 150%;
            }

            100% {
                left: 150%;
            }
        }

        @keyframes modalPop {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-15px);
            }

            60% {
                transform: translateY(-7px);
            }
        }

        @media (max-width: 768px) {
            .search-form {
                flex-direction: column;
            }

            .book-card {
                margin: 10px 0;
            }
        }

        .error-message {
            text-align: center;
            color: #e74c3c;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin: 20px 0;
            animation: fadeIn 0.8s ease-out;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1><i class="fas fa-book"></i>Books Explorer</h1>
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search books by title, author..." required>
            <select name="category">
                <option value="">All Categories</option>
                <option value="Fiction">Fiction</option>
                <option value="Science">Science</option>
                <option value="History">History</option>
                <option value="Technology">Technology</option>
            </select>
            <button type="submit"><i class="fas fa-search"></i> Search</button>
        </form>

        <?php if (isset($errorMessage)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                <p>Error: <?php echo htmlspecialchars($errorMessage); ?></p>
                <?php if (strpos($errorMessage, 'Failed to fetch') !== false): ?>
                    <p>This might be due to too many requests. Please try again later or use a different API key.</p>
                <?php endif; ?>
            </div>
        <?php elseif (isset($books['items'])): ?>
            <div class="row justify-content-center">
                <?php foreach ($books['items'] as $index => $book):
                    $info = $book['volumeInfo'];
                    $title = $info['title'] ?? 'No Title';
                    $authors = isset($info['authors']) ? implode(", ", $info['authors']) : 'Unknown';
                    $description = $info['description'] ?? 'No Description';
                    $thumbnail = $info['imageLinks']['thumbnail'] ?? 'https://via.placeholder.com/120x180';
                    $previewLink = $info['previewLink'] ?? '#';
                    ?>

                    <div class="col-md-4 col-sm-6">
                        <div class="book-card" style="--i: <?= $index ?>">
                            <img src="<?= $thumbnail ?>" alt="Book Cover">
                            <h3><?= $title ?></h3>
                            <p><strong>Author:</strong> <?= $authors ?></p>
                            <p><?= substr($description, 0, 100) ?>...</p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#bookModal<?= $index ?>">Read More</button>
                        </div>
                    </div>

                    <div class="modal fade" id="bookModal<?= $index ?>" tabindex="-1"
                        aria-labelledby="bookModalLabel<?= $index ?>" aria-hidden="true">
                        <!-- Modal content remains the same -->
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="bookModalLabel<?= $index ?>"><?= $title ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <img src="<?= $thumbnail ?>" alt="Book Cover">
                                    <p><strong>Author:</strong> <?= $authors ?></p>
                                    <p><?= substr($description, 0, 1000) ?></p>
                                </div>
                                <div class="modal-footer">
                                    <a href="<?= $previewLink ?>" target="_blank" class="btn btn-secondary">Read Full Book</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-book-open fa-2x mb-3"></i>
                <p>No books found. Try another search!</p>
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
include('footer.php');
?>
</body>

</html>