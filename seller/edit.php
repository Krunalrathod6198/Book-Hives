<?php
session_start();
include 'db_connection.php'; 

$seller_id = $_SESSION['seller_id'] ?? null;

if (!$seller_id) {
    echo "<script>alert('Unauthorized access!'); window.location.href='login.php';</script>";
    exit();
}
$query = "SELECT * FROM sellers WHERE seller_id=?";
$select = $conn->prepare($query);
if (!$select) {
    die("Prepare failed: " . $conn->error);
}
$select->bind_param("i", $seller_id);
$select->execute();
$result = $select->get_result();
$seller = $result->fetch_assoc();

if (!$seller) {
    echo "<script>alert('Seller not found!'); window.location.href='dashboard.php';</script>";
    exit();
}

if (isset($_POST['update_seller'])) {
    $sellername = $_POST['sellername'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_path = '../images/' . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            
            if (!empty($seller['image']) && file_exists('../images/' . $seller['image'])) {
                unlink('../images/' . $seller['image']);
            }
        } else {
            echo "<script>alert('Error uploading image!');</script>";
            exit();
        }
    } else {
        $image_name = $seller['image']; 
    }

    $update_query = "UPDATE sellers SET sellername=?, email=?, mobile=?, address=?,image=? WHERE seller_id=?";
    $updt = $conn->prepare($update_query);

    if (!$updt) {
        die("Prepare failed: " . $conn->error);
    }

    $updt->bind_param("sssssi", $sellername, $email, $mobile, $address, $image_name, $seller_id);

    if ($updt->execute()) {
        echo "<script>alert('Details updated successfully!'); window.location.href='seller_profile.php';</script>";
    } else {
        echo "<script>alert('Update failed. Try again!');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Seller Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4" style="max-width: 500px; width: 100%;">
            <h2 class="text-center text-primary mb-4">Update Seller Details</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="sellername" class="form-label">Seller Name</label>
                    <input type="text" class="form-control" name="sellername" id="sellername" value="<?php echo htmlspecialchars($seller['sellername']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" id="email" value="<?php echo htmlspecialchars($seller['email']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="mobile" class="form-label">Mobile</label>
                    <input type="number" class="form-control" name="mobile" id="mobile" value="<?php echo htmlspecialchars($seller['mobile']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control" name="address" id="address" rows="2" required><?php echo htmlspecialchars($seller['address']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="profile_image" class="form-label">Profile Image</label>
                    <input type="file" class="form-control" name="image">
                    <?php if (!empty($seller['image'])): ?>
                        <div class="mt-2">
                            <img src="../images/<?php echo htmlspecialchars($seller['image']); ?>" alt="Profile Image" class="img-thumbnail" width="100">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                            <a href="change_pass.php" >Click For Change Password</a>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary" name="update_seller">Update Details</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
