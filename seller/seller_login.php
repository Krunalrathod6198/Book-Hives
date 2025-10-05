<?php
session_start();
include 'db_connection.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sellername = trim($_POST['sellername']);
    $password = trim($_POST['password']);

    $query = "SELECT * FROM sellers WHERE sellername = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $sellername);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if ($password == $row['password']) {
            $_SESSION['seller_id'] = $row['seller_id'];
            $_SESSION['sellername'] = $row['sellername'];

            header("Location: seller_profile.php");
            exit;
        } else {
            $error = "Invalid Seller Name or Password!";
        }
    } else {
        $error = "Invalid Seller Name or Password!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-image: url('https://t4.ftcdn.net/jpg/04/10/47/27/240_F_410472701_KMPiSEm1HZDtWD1xT6kgLAiLs4RH33tE.jpg');
        background-size: cover;
        background-position: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-card {
        background-color: rgba(255, 255, 255, 0.2); /* More transparent */
        backdrop-filter: blur(10px); /* Frosted glass effect */
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        padding: 30px;
        width: 100%;
        max-width: 400px;
        color: #fff; /* White text for contrast */
    }

    .form-control {
        border-radius: 10px;
        background-color: rgba(255, 255, 255, 0.8);
        border: none;
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .btn-primary {
        border-radius: 10px;
        background: linear-gradient(135deg, #007bff, #0056b3);
        border: none;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0056b3, #003c80);
    }

    a {
        color: #fff;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    .card-title {
        font-weight: bold;
        color: #fff;
    }

    .alert {
        background-color: rgba(255, 0, 0, 0.8);
        border: none;
        color: #fff;
    }
</style>

</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="login-card">
        <h2 class="text-center card-title mb-4">Seller Login</h2>
        <?php if ($error) { echo "<div class='alert alert-danger text-center'>" . $error . "</div>"; } ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="sellername" class="form-label">Seller Name:</label>
                <input type="text" class="form-control" name="sellername" id="sellername" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" class="form-control" name="password" id="password" required>
            </div>

            <div class="mb-3 text-end">
                <a href="user_pass.php">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="text-center mt-3"><a href="seller_signup.php">Don't have an account? Sign Up</a></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
