<?php
session_start();
include 'db_connection.php'; 

if (!isset($_SESSION['user_id'])) {
    die("Error: User is not logged in.");
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM users WHERE user_id = ?";
$select = $conn->prepare($query);

if (!$select) {
    die("Error preparing statement: " . $conn->error);
}

$select->bind_param("i", $user_id);
$select->execute();
$result = $select->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    die("Error: User not found.");
}

if (isset($_POST['update'])) {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $image_path = $user['image'];
    $email_check_query = "SELECT user_id FROM users WHERE email = ? AND user_id != ?";
    $updt = $conn->prepare($email_check_query);
    $updt->bind_param("si", $email, $user_id);
    $updt->execute();
    $result = $updt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['error'] = "Error: This email is already in use!";
        header("Location: user_profile.php");
        exit();
    }

    
    if (!empty($_FILES['image']['name'])) {
        $image_name = basename($_FILES['image']['name']);
        $image_path = "images/" . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }


    $query = "UPDATE users SET username=?, email=?, mobile=?, address=?, image=? WHERE user_id=?";
    $update = $conn->prepare($query);

    if (!$update) {
        die("Error preparing statement: " . $conn->error);
    }

    $update->bind_param("sssssi", $username, $email, $mobile, $address, $image_path, $user_id);

    if ($update->execute()) {
        $_SESSION['success'] = "Profile updated successfully!";
        header("Location: user_profile.php?updated=" . time()); 
        exit();
    } else {
        $_SESSION['error'] = "Error updating profile: " . $update->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <form method="post" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
                <h2 class="text-center mb-4">Update Profile</h2>

            
                <?php if (isset($_SESSION['error'])) { ?>
                    <p class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
                <?php } ?>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="mobile" class="form-label">Mobile</label>
                    <input type="number" id="mobile" name="mobile" class="form-control" value="<?php echo htmlspecialchars($user['mobile'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea id="address" name="address" class="form-control"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="profile_image" class="form-label">Profile Image</label>
                    <input type="file" name="image" class="form-control">
                    <?php if (!empty($user['image'])) { ?>
                        <img src="<?php echo htmlspecialchars($user['image']); ?>" alt="Profile Image" class="img-thumbnail mt-2" width="100">
                    <?php } ?>
                </div>
                <div class="mb-3">
                            <a href="change_pass.php" >Click For Change Password</a>
                </div>


                <button type="submit" class="btn btn-primary w-100" name="update">Update Profile</button>
                <p class="text-center mt-3">
                    <a href="user_profile.php" class="text-decoration-none">Back to Profile</a>
                </p>
            </form>
        </div>
    </div>
</div>

</body>
</html>
