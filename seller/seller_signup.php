<?php
include 'db_connection.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$otp=rand(1000,9999);
$error = array();

if(isset($_POST['submit'])) {
    $sellername = $_POST['sellername'];
    $password = $_POST['password'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $con_pass = $_POST['con_password'];

    // Checking for duplicate entries
    $email_select = "SELECT email FROM sellers WHERE email='$email'";
    $result_email = mysqli_query($conn, $email_select);
    
    $mobile_select = "SELECT mobile FROM sellers WHERE mobile='$mobile'";
    $result_mobile = mysqli_query($conn, $mobile_select);
    
    $user_select = "SELECT sellername FROM sellers WHERE sellername='$sellername'";
    $result_user = mysqli_query($conn, $user_select);
    
    if(mysqli_num_rows($result_user) > 0) {
        $error['u'] = "Sellername exists";
    }
    if(mysqli_num_rows($result_mobile) > 0) {
        $error['m'] = "Mobile number already registered";
    }
    if(mysqli_num_rows($result_email) > 0) {
        $error['e'] = "Email already exists";
    }
    if ($con_pass !== $password) {
        $error['p'] = "Passwords do not match";
    }
    if (empty($address)) {
        $error['a'] = "Address is required";
    }

    if (empty($error)) {
        $image_name = "";  

        if (!empty($_FILES['profile_image']['name'])) {
            $target_dir = "../images/";
            $image_name = time() . "_" . basename($_FILES["profile_image"]["name"]); // Prevent duplicate filenames
            $image_path = $target_dir . $image_name;
            $imageFileType = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));

            $allowed_types = array("jpg", "jpeg", "png", "gif");
            if (!in_array($imageFileType, $allowed_types)) {
                $error['img'] = "Only JPG, JPEG, PNG, and GIF files are allowed.";
            } else {
                if (!move_uploaded_file($_FILES["profile_image"]["tmp_name"], $image_path)) {
                    $error['img'] = "Failed to upload image.";
                }
            }
        }

        if (empty($error)) {
            $query = "INSERT INTO sellers (sellername, password, mobile, email, address, image) 
                      VALUES ('$sellername', '$password', '$mobile', '$email', '$address', '$image_name')";

            if (mysqli_query($conn, $query)) {
                require 'C:\xampp\htdocs\book_hives\user\php mail\PHPMailer.php';
                require 'C:\xampp\htdocs\book_hives\user\php mail\SMTP.php';
                require 'C:\xampp\htdocs\book_hives\user\php mail\Exception.php';
                
                $to= $email;
                $from="krunalrathod1234567@gmail.com";
                $fromname="Book Hives";
                $subject=$otp;
               
            
            
            
            
                $mail = new PHPMailer(true);
                try         {
                                          
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';                  // SMTP server
                $mail->SMTPAuth   = true;
                $mail->Username   = 'krunalrathod1234567@gmail.com';    // SMTP username
                $mail->Password   = 'loap pcjc ikew miof';             // App password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;    // Encryption (TLS/SSL)
                $mail->Port       = 587;
            
                $mail->setFrom('krunalrathod1234567@gmail.com', "$fromname");
                $mail->addAddress("$to", "from:$from");
            
                $mail->isHTML(true);
                $mail->Subject = 'Subject of the email';
                $mail->Body    = '
                <div style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
                    <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 10px; 
                                box-shadow: 0 4px 12px rgba(0,0,0,0.1); overflow: hidden;">
                        
                        <div style="background-color: #7F9497; color: white; padding: 20px; text-align: center;">
                            <h2 style="margin: 0;">BookHives Support</h2>
                        </div>
        
                        <div style="padding: 20px; color: #333;">
                            <h3>Hello,</h3>
                            <h4>Your verification code is below described:</h5>
        
                            <div style="background-color: #f1f1f1; padding: 15px; margin: 15px 0; 
                                        border-left: 5px solid #7F9497;"><center><b><h1>
                                '.$otp .'</b></h1></center> 
                            </div>
        
                            <p>Do not share with anyone.</p>
                        </div>
        
                        <div style="background-color: #eee; padding: 15px; text-align: center; color: #777;">
                            <p style="margin: 0;">&copy; ' . date("Y") . ' BookHives.com | All rights reserved.</p>
                        </div>
                    </div>
                </div>';
            
                $mail->send();
             
                echo "<script>alert('OTP SENDED ON YOUR EMAIL');</script>";
                header("location: verifing_otp.php?otp=$otp");
              
             }  
             catch (Exception $e) 
             {  
                echo "<script>alert('ENTER CORRECT EMAIL');</script>";
              
             }
               
                exit;
            } else {
                echo "<div class='alert alert-danger text-center'>Error: " . mysqli_error($conn) . "</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Signup</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
        background-image: url('https://t4.ftcdn.net/jpg/04/10/47/27/240_F_410472701_KMPiSEm1HZDtWD1xT6kgLAiLs4RH33tE.jpg');
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            padding: 30px;
            color: #fff;
        }

        .form-control {
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.8);
        }

        .btn-primary {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #0083b0, #005f73);
        }

        .text-danger {
            font-size: 0.9rem;
        }

        a {
            color: #fff;
            text-decoration: underline;
        }

        a:hover {
            color: #e0f7fa;
        }

        h2 {
            color: #ffffff;
            font-weight: 700;
        }
    </style>
</head>
<body>
<br><br><br><br><br><br><br>
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4" style="max-width: 450px; width: 100%;">
        <h2 class="text-center mb-4">Seller Signup</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="sellername" class="form-label">Seller Name</label>
                <input type="text" class="form-control" name="sellername" id="sellername" required>
                <?php if(isset($error['u'])){ echo "<div class='alert alert-danger text-danger'>*" . $error['u'] . "</div>"; } ?>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" name="email" id="email" required>
                <?php if(isset($error['e'])){ echo "<div class='alert alert-danger text-danger'>*" . $error['e'] . "</div>"; } ?>
            </div>

            <div class="mb-3">
                <label for="mobile" class="form-label">Mobile</label>
                <input type="number" class="form-control" name="mobile" id="mobile" required>
                <?php if(isset($error['m'])){ echo "<div class='alert alert-danger text-danger'>*" . $error['m'] . "</div>"; } ?>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" name="address" id="address" rows="2" required></textarea>
                <?php if(isset($error['a'])){ echo "<div class='alert alert-danger text-danger'>*" . $error['a'] . "</div>"; } ?>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password" required>
            </div>

            <div class="mb-3">
                <label for="con_password" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" name="con_password" id="con_password" required>
                <?php if(isset($error['p'])){ echo "<div class='alert alert-danger text-danger'>*" . $error['p'] . "</div>"; } ?>
            </div>

            <div class="mb-3">
                <label for="profile_image" class="form-label">Profile Image</label>
                <input type="file" class="form-control" name="profile_image">
                <?php if(isset($error['img'])){ echo "<div class='alert alert-danger text-danger'>>*" . $error['img'] . "</div>"; } ?>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100">Sign Up</button>
        </form>
        <p class="text-center mt-3"><a href="seller_login.php">Already have an account? Login</a></p>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

