<?php
require 'db_connection.php';
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$showModal = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO messages (email, message) VALUES ('$email', '$message')";
    if ($conn->query($sql) === TRUE) {
        $showModal = true;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact Us - Book Hives</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #f5f7fa, #c3cfe2);
        }

        .bg-img1 {
            background: url('../images/contact.png') center/cover no-repeat;
            padding: 90px 0;
            color: white;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
            text-align: center;
        }

        .contact-container {
            background: #fff;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            margin-top: -40px;
        }

        .contact-container h4 {
            font-weight: 600;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-primary {
            background-color: #e74c3c;
            border: none;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            background: #e74c3c;
            color: white;
        }

        .modal-footer .btn-primary {
            background: #e74c3c;
        }
    </style>
</head>
<body>

<?php require 'navbaar.php'; ?>

<!-- Hero Section -->
<section class="bg-img1">
    <h2 class="display-5 fw-bold">Contact Us</h2>
</section>

<!-- Contact Form -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 contact-container">
            <h4 class="text-center mb-4">Send Us A Message</h4>
            <form method="post" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">Your Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="example@domain.com">
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Your Message</label>
                    <textarea class="form-control" id="message" name="message" rows="4" required placeholder="Write your message here..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">Send Message</button>
            </form>
        </div>
    </div>
</div>

<!-- Thank You Modal -->
<div class="modal fade" id="thankYouModal" tabindex="-1" aria-labelledby="thankYouLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="thankYouLabel">Thank You!</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        We appreciate you reaching out. We'll get back to you as soon as possible!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<script>
    <?php if ($showModal): ?>
        const modal = new bootstrap.Modal(document.getElementById('thankYouModal'));
        modal.show();
    <?php endif; ?>
</script>

</body>
</html>
