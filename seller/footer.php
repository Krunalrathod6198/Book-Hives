<footer class="footer mt-5">
    <div class="container footer-container">
        <div class="row text-center text-md-start">
            <div class="col-lg-6 col-md-12 mb-4">
                <h5 class="text-uppercase fw-bold">About Us</h5>
                <p class="text-muted">
                    At <strong>BookHives</strong>, we connect readers through quality second-hand books. We believe in sustainability, affordability, and the joy of reading.
                </p>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="text-uppercase fw-bold">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="footer-link">Home</a></li>
                    <li><a href="api_book.php" class="footer-link">Features</a></li>
                    <li><a href="contact.php" class="footer-link">Contact</a></li>
                    <li><a href="about.php" class="footer-link">About Us</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="text-uppercase fw-bold">Get in Touch</h5>
                <p class="text-muted mb-1"><strong>Email:</strong> support@bookhives.com</p>
                <p class="text-muted mb-1"><strong>Phone:</strong> +91 98765 43210</p>
                <p class="text-muted"><strong>Address:</strong> 123, Book Street, Knowledge City, India</p>
            </div>
        </div>



        <hr>
        <div class="text-center text-muted small">
            © <?php echo date('Y'); ?> <b>Book</b>Hives. All rights reserved.
        </div>
    </div>
</footer>

<style>
    .footer {
        background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
        padding: 40px 0 20px;
        font-family: 'Segoe UI', sans-serif;
    }

    .footer-container {
        max-width: 1000px;
        background: #ffffff;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    }

    .footer h5 {
        color: #2c3e50;
        font-size: 1.25rem;
        margin-bottom: 20px;
    }

    .footer p,
    .footer .footer-link {
        color: #7f8c8d;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .footer .footer-link:hover {
        color: #e67e22;
        text-decoration: underline;
    }

    .footer hr {
        border-color: #ddd;
        margin: 30px 0 15px;
    }

    .form-control {
        min-width: 250px;
    }

    .btn-warning {
        background-color: #e67e22;
        border: none;
        padding: 0.5rem 1.25rem;
        transition: background-color 0.3s ease;
    }

    .btn-warning:hover {
        background-color: #cf6b0f;
    }

    @media (max-width: 767px) {
        .footer .row {
            text-align: center;
        }

        .form-control {
            width: 100% !important;
        }
    }
</style>
