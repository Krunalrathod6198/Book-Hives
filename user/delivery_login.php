<?php
session_start();
include 'db_connection.php';

$select="select * from delivery_boys";
$result=mysqli_query($conn,$select); 
$row=mysqli_fetch_array($result);
$email=$row['email'];
$password=$row['password'];

if(isset($_POST['sub']))
{
    $e=$_POST['email'];
$p=$_POST['password'];
if($email == $e & $p == $password)
{
    header("location: delivery_dashboard.php");
}
else
{
    $error="Email or Password Is Incorrect "  ; 
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delivery Boy Login</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
        .login-title {
            font-weight: 600;
            color: #1976d2;
        }
        .icon {
            font-size: 50px;
            color: #1976d2;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card p-4 login-card">
                <div class="text-center">
                    <div class="icon">🚚</div>
                    <h3 class="login-title">Delivery Boy Login</h3>
                    <p class="text-muted mb-4">Enter your credentials to continue</p>
                </div>
                <form method="post">
                    <input type="email" name="email" placeholder="Email" required class="form-control mb-3">
                    <input type="password" name="password" placeholder="Password" required class="form-control mb-3">
                    <button name="sub" class="btn btn-primary w-100">Login</button>
                    <?php if (isset($error)) echo "<div class='alert alert-danger mt-3 text-center'>$error</div>"; ?>
                </form>
                <div class="text-center mt-3">
                    <small>Don't have an account? <a href="delivery_signup.php">Sign up here</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
