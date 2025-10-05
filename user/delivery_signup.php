<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure password hash

    $check = mysqli_prepare($conn, "SELECT * FROM delivery_boys WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    $res = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($res) > 0) {
        $error = "Email already exists!";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO delivery_boys (name, email, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Signup successful! You can now login.";
        } else {
            $error = "Signup failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delivery Boy Signup</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #bbdefb, #e3f2fd);
            font-family: 'Segoe UI', sans-serif;
        }
        .signup-card {
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            animation: fadeIn 0.7s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .title-icon {
            font-size: 50px;
            color: #1976d2;
        }
        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-6 col-lg-5">
        <div class="card p-4 signup-card">
            <div class="text-center mb-3">
                <div class="title-icon">🚚</div>
                <h3 class="fw-bold text-primary">Delivery Boy Signup</h3>
                <p class="text-muted">Join our team and start delivering!</p>
            </div>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Sign Up</button>
            </form>

            <?php if (isset($error)) echo "<div class='alert alert-danger mt-3 text-center'>$error</div>"; ?>
            <?php if (isset($success)) echo "<div class='alert alert-success mt-3 text-center'>$success</div>"; ?>

            <div class="text-center mt-3">
                <small>Already have an account? <a href="delivery_login.php">Login here</a></small>
            </div>
        </div>
    </div>
</div>

</body>
</html>
