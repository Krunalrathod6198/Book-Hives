<?php include "adminheader.php"; ?>

<?php
$conn = mysqli_connect("localhost", "root", "", "book_hives");
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

$query = "SELECT * FROM admins";
$result = mysqli_query($conn, $query);
?>

<style>
.profile-card {
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
  padding: 30px 20px;
  margin-bottom: 30px;
  text-align: center;
  transition: all 0.4s ease-in-out;
  position: relative;
  overflow: hidden;
}
.profile-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 35px rgba(0,0,0,0.2);
}
.profile-card img.profile-img {
  width: 110px;
  height: 110px;
  object-fit: cover;
  border-radius: 50%;
  border: 4px solid #fff;
  margin-bottom: 15px;
  box-shadow: 0 0 12px rgba(0,0,0,0.15);
  transition: 0.3s ease;
}
.profile-card:hover img.profile-img {
  box-shadow: 0 0 18px rgba(0,123,255,0.6);
}
.profile-card h5 {
  font-weight: 600;
  font-size: 20px;
  color: #343a40;
}
.profile-card p {
  color: #6c757d;
  font-size: 14px;
  margin: 5px 0;
}
.profile-card .info {
  margin-top: 20px;
  border-top: 1px solid #dee2e6;
  padding-top: 15px;
}
.profile-card .btn {
  margin-top: 10px;
}
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.fade-in {
  animation: fadeInUp 0.7s ease forwards;
}
</style>

<div class="clearfix"></div>
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="row mt-4">

      <?php 
      $delay = 0.1;
      while ($row = mysqli_fetch_assoc($result)) {
        $imagePath = "../images/" . $row['image'];
        if (!file_exists($imagePath) || empty($row['image'])) {
            $imagePath = "https://via.placeholder.com/110x110";
        }
      ?>
        <div class="col-sm-12 col-md-6 col-lg-4 d-flex align-items-stretch fade-in" style="animation-delay: <?php echo $delay; ?>s;">
          <div class="profile-card w-100">
            <img src="<?php echo $imagePath; ?>" class="profile-img" alt="Admin Image">
            <h5><?php echo ucfirst($row['username']); ?></h5>
            <p>Email: <?php echo $row['email']; ?></p>
            <div class="info">
              <p><strong>Admin ID:</strong> <?php echo $row['admin_id']; ?></p>
              <p><strong>Username:</strong> <?php echo $row['username']; ?></p>
              <a href="#" class="btn btn-sm btn-primary mt-2">Edit Profile</a>
            </div>
          </div>
        </div>
      <?php 
        $delay += 0.1; 
      } 
      ?>

    </div>
  </div>
</div>

<a href="javascript:void(0);" class="back-to-top"><i class="fa fa-angle-double-up"></i></a>
<div class="overlay toggle-menu"></div>

<?php include "adfooter.php"; ?>
