<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<?php
include('adminheader.php');
?>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow rounded-4">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
          <h4><i class="bi bi-person-plus-fill me-2"></i>Admin Registration</h4>
        </div>
        <div class="card-body">

          <form action="" method="POST" enctype="multipart/form-data">

            <!-- Username -->
            <div class="mb-3">
              <label for="username" class="form-label"><i class="bi bi-person-fill me-2"></i>Username</label>
              <input type="text" class="form-control" id="username" name="username" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label for="password" class="form-label"><i class="bi bi-lock-fill me-2"></i>Password</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label for="email" class="form-label"><i class="bi bi-envelope-fill me-2"></i>Email</label>
              <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <!-- Image Upload -->
            <div class="mb-3">
              <label for="image" class="form-label"><i class="bi bi-image-fill me-2"></i>Profile Image</label>
              <input type="file" class="form-control" id="image" name="image" accept="image/*">
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-success w-100">
              <i class="bi bi-check-circle me-2"></i>Register Admin
            </button>

          </form>

        </div>
      </div>
    </div>
  </div>
</div>
<?php
$conn = mysqli_connect("localhost", "root", "", "book_hives");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];

    // Image Upload
    $image = $_FILES['image']['name'];
    $target = "../images/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $query = "INSERT INTO admins (username, password, email, image) VALUES ('$username', '$password', '$email', '$image')";
    mysqli_query($conn, $query);

    echo "Admin registered successfully!";
}
?>
