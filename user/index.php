<!DOCTYPE html>
<html lang="en">
<head>
  <title>BookStore - Home</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" />

  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <style>
    body {
      background-color: #f2f2f2;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .card:hover {
      transform: translateY(-10px);
      transition: all 0.3s ease-in-out;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .carousel-inner img {
      border-radius: 10px;
      height: 500px;
      width: 100%;
      object-fit: cover;
    }

    .carousel-inner {
      padding-left: 15px;
      padding-right: 15px;
    }

    .hero-section, .features-section {
      background: linear-gradient(to right, #fdf6e3, #fff);
    }

    .card-title {
      font-weight: 600;
      color: #333;
    }

    .btn-primary {
      background-color: #0077cc;
      border: none;
    }

    .btn-primary:hover {
      background-color: #005fa3;
    }

    .display-4 {
      color: #005fa3;
    }

    .card-img-top {
      padding: 2rem !important;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      background-color: rgba(0, 0, 0, 0.3);
      border-radius: 50%;
    }

    .feature-icon {
      transition: transform 0.3s ease;
    }

    .feature-icon:hover {
      transform: scale(1.2);
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Navigation -->
<?php require 'navbaar.php'; ?>

<!-- Carousel -->
<div id="mainCarousel" class="carousel slide mb-5 mt-3 px-3" data-bs-ride="carousel">
  <br>
  <br>
 
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="3"></button>
  </div>
  <div class="carousel-inner rounded-4 animate__animated animate__fadeIn">
    <div class="carousel-item active">
      <img src="../images/book.jpg" class="d-block w-100" alt="Bookstore">
    </div>
    <div class="carousel-item">
      <img src="../images/yes.jpg" class="d-block w-100" alt="Events">
    </div>
    <div class="carousel-item">
      <img src="../images/ok.jpg" class="d-block w-100" alt="Offers">
    </div>
    <div class="carousel-item">
      <img src="../images/sm.jpg" class="d-block w-100" alt="Home">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
  </button>
</div>

<!-- Featured Books -->
<section class="container py-5 px-3">
  <div class="text-center mb-5">
    <h2 class="display-4 fw-bold animate__animated animate__fadeInUp">Our Books</h2>
    <p class="lead text-muted animate__animated animate__fadeInUp">Discover our top programming books curated just for you</p>
  </div>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0 p-2 animate__animated animate__fadeInUp">
        <img src="../images/1742266735_java.jpg" class="card-img-top" alt="Java Book" style="height: 400px; object-fit: contain;">
        <div class="card-body text-center">
          <h5 class="card-title">Java Programming</h5>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0 p-2 animate__animated animate__fadeInUp animate__delay-1s">
        <img src="../images/1742267269_4872_C++.jpg" class="card-img-top" alt="C++ Book" style="height: 400px; object-fit: contain;">
        <div class="card-body text-center">
          <h5 class="card-title">C++ Programming</h5>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0 p-2 animate__animated animate__fadeInUp animate__delay-2s">
        <img src="../images/1742267445_6959_asp.jpg" class="card-img-top" alt="ASP Book" style="height: 400px; object-fit: contain;">
        <div class="card-body text-center">
          <h5 class="card-title">ASP.NET Programming</h5>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-5">
    <a href="shop.php" class="btn btn-primary btn-lg px-4 animate__animated animate__fadeInUp animate__delay-3s">Browse All Books</a>
  </div>
</section>


  <<!-- Features Section -->
<section class="py-5 features-section px-3">
  <div class="container">
    <div class="row g-4">
      
      <!-- Buy Second-Hand Books -->
      <div class="col-md-4 text-center">
        <div class="p-4 rounded-3 bg-white shadow-sm h-100 animate__animated animate__zoomIn">
          <i class="bi bi-book-half text-success feature-icon" style="font-size: 2.5rem;"></i>
          <h3 class="h4 mt-3">Second-Hand Books</h3>
          <p class="text-muted">Buy quality second-hand books and save money while reading more.</p>
        </div>
      </div>

      <!-- Read Before You Buy -->
      <div class="col-md-4 text-center">
        <div class="p-4 rounded-3 bg-white shadow-sm h-100 animate__animated animate__zoomIn animate__delay-1s">
        <i class="bi bi-cash-stack" style="font-size: 2.5rem;"></i>
        <h3 class="h4 mt-3">Pay And Read</h3>
          <p class="text-muted">Pay And Read Your Favorite Book.</p>
        </div>
      </div>

      <!-- Affordable Prices -->
      <div class="col-md-4 text-center">
        <div class="p-4 rounded-3 bg-white shadow-sm h-100 animate__animated animate__zoomIn animate__delay-2s">
          <i class="bi bi-currency-rupee text-danger feature-icon" style="font-size: 2.5rem;"></i>
          <h3 class="h4 mt-3">Affordable Pricing</h3>
          <p class="text-muted">Get your favorite books at the best prices with exclusive deals.</p>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Testimonials -->
<section class="py-5 bg-white">
  <div class="container text-center">
    <h2 class="display-5 fw-bold mb-5 animate__animated animate__fadeInUp">What Our Users Say</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="p-4 shadow rounded animate__animated animate__fadeInLeft">
          <p class="text-muted fst-italic">"Book Hives is a game changer! I bought all my semester books at a great price!"</p>
          <h6 class="mt-3">- Priya Sharma</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 shadow rounded animate__animated animate__fadeInUp">
          <p class="text-muted fst-italic">"Fast delivery and great support. I even donated some old books!"</p>
          <h6 class="mt-3">- Rahul Verma</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 shadow rounded animate__animated animate__fadeInRight">
          <p class="text-muted fst-italic">"Nice platform for second-hand books. The quality exceeded my expectations."</p>
          <h6 class="mt-3">- Sneha Joshi</h6>
        </div>
      </div>
    </div>
  </div>
</section>



<!-- CTA Banner -->
<section class="py-5 text-white" style="background: linear-gradient(to right, #0077cc, #005fa3);">
  <div class="container text-center">
    <h2 class="display-6 fw-bold mb-3 animate__animated animate__zoomIn"> Donate Your Books</h2>
    <p class="lead mb-4">Help someone find their next favorite book. It's fast, easy, and free.</p>
    <a href="../donate/donate_book.php" class="btn btn-light btn-lg">Donate Now</a>
  </div>
</section>
w
<!-- Footer -->
<?php include 'footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
