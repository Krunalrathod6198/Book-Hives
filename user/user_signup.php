<?php
include("db_connection.php");
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
$otp=rand(1000,9999);

if(isset($_POST['sign'])) {
    $error = array();
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $Mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $con_pass = $_POST['con_password'];

   
    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../images/"; // Ensure this folder exists and is writable
        
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
    
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
        // Allowed file types
        $allowed_types = array("jpg", "jpeg", "png", "gif");
    
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $profile_image = $target_file; // Store relative path in DB
            } else {
                $error['image'] = "Failed to upload image.";
            }
        } else {
            $error['image'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
        }
    } else {
        $profile_image = "images/default.png"; // Set a default image if no image is uploaded
    }
    
    
    

    // Duplicate check queries
    $email_select = "SELECT email FROM users WHERE email='$email'";
    $result_email = mysqli_query($conn, $email_select);

    $mobile_select = "SELECT mobile FROM users WHERE mobile='$Mobile'";
    $result_mobile = mysqli_query($conn, $mobile_select);

    $user_select = "SELECT username FROM users WHERE username='$username'";
    $result_user = mysqli_query($conn, $user_select);

    if (mysqli_num_rows($result_user) > 0) {
        $error['u'] = "Username Exist";
    }
    if (mysqli_num_rows($result_email) > 0) {
        $error['e'] = "Email Exist";
    }
    if (mysqli_num_rows($result_mobile) > 0) {
        $error['m'] = "Mobile Exist";
    }
    if ($con_pass != $password) {
        $error['p'] = "Password Not Match";
    }

    if (empty($error)) {
        $query = "INSERT INTO users (username, password, email, Mobile, address, image) 
                  VALUES ('$username', '$password', '$email', '$Mobile', '$address', '$profile_image')";
        if (mysqli_query($conn, $query)) 
        {                   
            
        
           
                
                
               
                
            
              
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
                $mail->Body    =  '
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
             
                
                header("Location: verifing_otp.php?otp=$otp");
              
             }  
             catch (Exception $e) 
             {  
                echo "<script>alert('ENTER CORRECT EMAIL');</script>";
              
             }
            
            
           
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Signup</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
  <style>
    body {
      background: url('../images/sign up.avif') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      position: relative;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-color: rgba(0, 0, 0, 0.6);
      z-index: 0;
    }

    .signup-container {
      position: relative;
      z-index: 2;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .signup-form {
  background: rgba(255, 255, 255, 0.1); /* Transparent background */
  padding: 30px;
  border-radius: 20px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
  width: 100%;
  max-width: 450px;
  animation: slideIn 0.6s ease-out;
  backdrop-filter: blur(12px); /* Glass effect */
  border: 1px solid rgba(255, 255, 255, 0.3);
  color: #fff;
}


    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .signup-form label,
.signup-form h2,
.signup-form a,
.signup-form .alert {
  color: #fff;
}

.signup-form .form-control {
  background-color: rgba(255, 255, 255, 0.2);
  color: #fff;
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.signup-form .form-control::placeholder {
  color: #e0e0e0;
}

.signup-form .form-control:focus {
  background-color: rgba(255, 255, 255, 0.3);
  color: #000;
}


    .alert {
      margin-top: 5px;
      padding: 6px 12px;
    }

    .btn-primary {
      background-color: #7F9497;
      border: none;
    }

    .btn-primary:hover {
      background-color: #697c7e;
    }
  </style>
</head>
<body>
  <div class="signup-container">
    <form method="post" action="user_signup.php" enctype="multipart/form-data" class="signup-form">
     <center> <h2>User Signup</h2></center>

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
        <?php if (isset($error['u'])) echo "<div class='alert alert-danger text-danger'>* {$error['u']}</div>"; ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
        <input type="hidden" name="otp" value="<?php echo $otp; ?>">
        <?php if (isset($error['e'])) echo "<div class='alert alert-danger text-danger'>* {$error['e']}</div>"; ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Mobile</label>
        <input type="number" name="mobile" class="form-control" required>
        <?php if (isset($error['m'])) echo "<div class='alert alert-danger text-danger'>* {$error['m']}</div>"; ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="con_password" class="form-control" required>
        <?php if (isset($error['p'])) echo "<div class='alert alert-danger text-danger'>* {$error['p']}</div>"; ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Profile Image</label>
        <input type="file" name="image" class="form-control">
        <?php if (isset($error['image'])) echo "<div class='alert alert-danger text-danger'>* {$error['image']}</div>"; ?>
      </div>

      <button type="submit" name="sign" class="btn btn-primary w-100">Sign Up</button>

      <p class="text-center mt-3">
        <a href="user_login.php" class="text-decoration-none">Already have an account?</a>
      </p>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
