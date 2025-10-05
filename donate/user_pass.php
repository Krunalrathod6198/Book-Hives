

<?php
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
            <form method="post" action='userpass_otp.php' class="form-container">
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

