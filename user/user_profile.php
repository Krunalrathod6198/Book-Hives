<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM users WHERE user_id = ?";
$select = $conn->prepare($query);
$select->bind_param("i", $user_id);
$select->execute();
$result = $select->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo '<a href="user_login.php" class="btn btn-primary">Your Orders</a>';
    exit;
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: user_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"/>
  <style>
    body {
      background: linear-gradient(to right, #4facfe, #00f2fe);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    .profile-container {
      width: 400px;
      background: #ffffff;
      border-radius: 20px;
      padding: 35px 30px;
      text-align: center;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      animation: fadeIn 0.8s ease;
      position: relative;
    }

    .profile-img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 5px solid #fff;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
      margin-bottom: 15px;
      animation: popImage 0.6s ease-in-out;
    }

    h2 {
      color: #333;
      font-weight: 600;
    }

    .info-text {
      color: #555;
      font-size: 15px;
      margin: 8px 0;
    }

    .info-text i {
      color: #007bff;
      margin-right: 6px;
    }

    .btn-container {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-top: 25px;
    }

    .btn-container a,
    .btn-container button {
      padding: 12px;
      font-size: 15px;
      border-radius: 8px;
      font-weight: 500;
      border: none;
      color: white;
      text-decoration: none;
      transition: all 0.3s ease-in-out;
    }

    .logout-btn { background-color: #e74c3c; }
    .logout-btn:hover { background-color: #c0392b; }

    .dashboard-btn { background-color: #3498db; }
    .dashboard-btn:hover { background-color: #2980b9; }

    .edit-btn { background-color: #2ecc71; }
    .edit-btn:hover { background-color: #27ae60; }

    .close-btn {
      position: absolute;
      top: 15px;
      right: 20px;
      font-size: 22px;
      background: none;
      border: none;
      color: #ff4d4d;
      cursor: pointer;
    }

    .close-btn:hover {
      color: #d43f3f;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes popImage {
      0% { transform: scale(0.8); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }
  </style>
</head>
<body>

<div class="profile-container">
  <button class="close-btn" onclick="window.location.href='index.php'">&times;</button>

  <?php if (!empty($user['image'])): ?>
    <img src="../images/<?php echo htmlspecialchars($user['image']); ?>" class="profile-img" alt="Profile Image">
  <?php else: ?>
    <img src="default-profile.png" class="profile-img" alt="Default Profile Image">
  <?php endif; ?>

  <h2><?php echo htmlspecialchars($user['username']); ?></h2>

  <p class="info-text"><i class="bi bi-envelope-at-fill"></i><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></p>
  <p class="info-text"><i class="bi bi-calendar-check"></i>Registered on: <?php echo htmlspecialchars($user['created_at'] ?? 'N/A'); ?></p>
  <p class="info-text"><i class="bi bi-telephone-fill"></i><?php echo htmlspecialchars($user['mobile'] ?? 'Not Provided'); ?></p>
  <p class="info-text"><i class="bi bi-geo-alt-fill"></i><?php echo htmlspecialchars($user['address'] ?? 'Not Provided'); ?></p>

  <div class="btn-container">
    <form method="post">
      <button type="submit" name="logout" class="logout-btn">Logout</button>
    </form>
    <a href="user_orders.php" class="dashboard-btn">Your Orders</a>
    <a href="user_edit.php" class="edit-btn">Edit Profile</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
