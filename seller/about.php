<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us - Book Hives</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      background-color: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .hero-section {
      background: url('../images/contact.png') center center/cover no-repeat;
      height: 250px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      position: relative;
    }

    .hero-section::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.4);
    }

    .hero-section h1 {
      position: relative;
      font-size: 2.5rem;
      font-weight: bold;
    }

    .about-card {
      background: white;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      margin-top: -60px;
    }

    .about-card h2 {
      font-size: 1.8rem;
      color: #343a40;
      margin-bottom: 1rem;
    }

    .about-card p {
      font-size: 1.05rem;
      color: #555;
      line-height: 1.7;
    }

    @media (max-width: 768px) {
      .hero-section h1 {
        font-size: 2rem;
      }

      .about-card {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<?php include 'navbaar.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
  <h1>About Us</h1>
</section>

<!-- About Content -->
<div class="container">
  <div class="about-card mx-auto mt-4 mb-5 text-center">
    <h2>Welcome to Book Hives</h2>
    <p>
      Book Hives is a platform dedicated to making education more affordable. 
      We help students buy and sell second-hand school and college books easily.
    </p>
    <p>
      Our goal is to ensure that books are accessible and reused rather than wasted. 
      Whether you're searching for your next semester’s materials or want to sell unused ones, Book Hives is here to help.
    </p>
    <p>
      Thank you for supporting a more sustainable and student-friendly way of learning.
    </p>
  </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
