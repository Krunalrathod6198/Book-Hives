<?php session_start(); ?>  <!-- Ensure session is started -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<nav class="navbar navbar-expand-sm fixed-top bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><b>Book</b>Hives</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="api_book.php">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
        
            <div class="d-flex align-items-center">
                <a href="../donate/display_books.php" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Donated Books">
                    <img src="../images/book (1).png" class="me-4" height="23px" width="25px" alt="">
                </a>
                <a href="../seller/seller_dashboard.php" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Seller Dashboard">
                    <i class="bi bi-coin me-4 hover-icon"></i>
                </a>
                <a href="user_orders.php" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Your Orders">
                    <i class="bi bi-bag-fill me-4 hover-icon"></i>
                </a>
                
                
                <!-- Cart Icon with Counter -->
                <a href="cart.php" class="position-relative me-4" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Your Cart">
                    <i class="bi bi-cart-fill hover-icon"></i>
                    <?php if (!empty($_SESSION['cart'])): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo count($_SESSION['cart']); ?>
                        </span>
                    <?php endif; ?>
                </a>

                <a href="user_profile.php" data-bs-toggle="tooltip" data-bs-placement="bottom" title="User Profile">
                    <i class="bi bi-person-circle me-4 hover-icon"></i>
                </a>
                <a href="delivery_login.php" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Delivery boy ">
                <i class="fas fa-truck fa-4 text-primary"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>