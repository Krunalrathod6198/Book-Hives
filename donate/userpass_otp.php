
<?php
include 'db_connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



 if(isset($_POST['sub']))
{ 
  
$otp=$_POST['otp'];

    $email=$_POST['email'];
    
    
   
    

  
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
    $mail->Body    = "your otp is:<h1>$subject</h1>";

    $mail->send();
 
    echo "<script>alert('OTP SENDED ON YOUR EMAIL');</script>";
  
 }  
 catch (Exception $e) 
 {  
    echo "<script>alert('ENTER CORRECT EMAIL');</script>";
  
 }

}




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
            <form method="post" action='user_passotp.php' class="form-container">
                <h2 class="text-center mb-4">OTP Verification </h2>

               

                

                <div class="mb-3">
              
                      <label for="password" class="form-label">Enter otp</label>
                   
                   <input type="number"  name="v_otp" class="form-control" required>
                   <input type="hidden" name="otp" value="<?php echo $otp; ?>">
                
                     
                     

                </div>

                <button type="submit" name="submit"  class="btn btn-primary w-100 ">Submit</button>
               

            </form>
        </div>
    </div>
</div>

 <!-- hello hii
   -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html> 

