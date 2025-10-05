<?php
session_start();
include 'db_connection.php'; 

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit;
}

$seller_id = $_SESSION['seller_id'];
$query = "SELECT * FROM sellers WHERE seller_id = '$seller_id'";
$result = mysqli_query($conn, $query);
$seller = mysqli_fetch_assoc($result);

if (!$seller) {
    echo "Seller not found.";
    exit;
}

$profile_image = (!empty($seller['image'])) ? '../images/' . $seller['image'] : '../images/user-placeholder.png';

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: seller_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Seller Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes popImage {
      0% { transform: scale(0.8); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }

    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      min-height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .profile-container {
      background: rgba(255, 255, 255, 0.95);
      padding: 35px;
      border-radius: 20px;
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
      text-align: center;
      width: 100%;
      max-width: 420px;
      animation: fadeIn 0.8s ease-in-out;
      position: relative;
    }

    .profile-img {
      width: 130px;
      height: 130px;
      object-fit: cover;
      border-radius: 50%;
      border: 4px solid #fff;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      margin-bottom: 15px;
      animation: popImage 0.8s ease;
    }

    h2 {
      margin-bottom: 10px;
      color: #333;
    }

    .profile-details p {
      margin: 6px 0;
      color: #555;
      font-size: 15px;
    }

    .btn-container {
      margin-top: 20px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .btn-container a,
    .btn-container button {
      padding: 12px;
      font-size: 15px;
      font-weight: 600;
      border-radius: 10px;
      text-align: center;
      color: #fff;
      border: none;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .btn-container button:hover,
    .btn-container a:hover {
      transform: scale(1.05);
    }

    .logout-btn {
      background: #e74c3c;
    }
    .logout-btn:hover {
      background: #c0392b;
    }

    .dashboard-btn {
      background: #3498db;
    }
    .dashboard-btn:hover {
      background: #2980b9;
    }

    .edit-btn {
      background: #2ecc71;
    }
    .edit-btn:hover {
      background: #27ae60;
    }

    .call-btn {
      background: #f39c12;
    }
    .call-btn:hover {
      background: #e67e22;
    }

    .close-btn {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 22px;
      background: none;
      border: none;
      color: #888;
      cursor: pointer;
    }

    .close-btn:hover {
      color: #000;
    }

    @media (max-width: 450px) {
      .profile-container {
        margin: 20px;
        padding: 25px;
      }
    }
  </style>
</head>
<body>
  <div class="profile-container">
    <button onclick="window.location.href='seller_dashboard.php'" class="close-btn">&times;</button>
    <img src="<?php echo $profile_image; ?>" alt="Profile Picture" class="profile-img">
    <h2><?php echo htmlspecialchars($seller['sellername']); ?></h2>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <div class="profile-details text-start mt-3">
  <p><i class="bi bi-person-circle me-2"></i><strong>Name:</strong> <?php echo htmlspecialchars($seller['sellername']); ?></p>
  <p><i class="bi bi-envelope-fill me-2"></i><strong>Email:</strong> <?php echo htmlspecialchars($seller['email'] ?? 'N/A'); ?></p>
  <p><i class="bi bi-telephone-fill me-2"></i><strong>Mobile:</strong> <?php echo htmlspecialchars($seller['mobile'] ?? 'N/A'); ?></p>
  <p><i class="bi bi-geo-alt-fill me-2"></i><strong>Address:</strong> <?php echo htmlspecialchars($seller['address'] ?? 'Not Provided'); ?></p>
</div>

    <div class="btn-container">
      <form method="post">
        <button type="submit" name="logout" class="logout-btn">Logout</button>
      </form>
      <a href="seller_dashboard.php" class="dashboard-btn">Go to Dashboard</a>
      <a href="edit.php" class="edit-btn">Edit Profile</a>
      <?php if (!empty($seller['mobile'])): ?>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
