<?php
include("db_connection.php");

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
        if (mysqli_query($conn, $query)) {
            
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}




$otp=rand(1000,9999);
?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
   
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-container {
            background: #ffffff;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar {
            background: #2f2f2f;
        }

        .navbar-brand {
            color: black !important;
        }

        .navbar-nav .nav-link {
            color: black !important;
        }

        .hover-icon:hover {
            color:black;
        }
        #note{
            background-color:rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <form method="post" action='verifing_otp.php' class="form-container">
                <h2 class="text-center mb-4">Email Verification </h2>

               

                

                <div class="mb-3">
                <div id="note">
                        <?php
                            echo "<p>*note: Remember Your Verification code send on This Email.</p>";                        
                        ?>
                    </div>
                    <label for="password" class="form-label">Enter Email</label>
                   
                    <input type="email"  name="email"  class="form-control">
                    <input type="hidden" name="otp" value="<?php echo $otp; ?>">
                
                    
                     
                </div>

                <button type="submit" name="sub"  class="btn btn-primary w-100 ">Submit</button>
               

            </form>
        </div>
    </div>
</div>

 <!-- hello hii
   -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html> 

