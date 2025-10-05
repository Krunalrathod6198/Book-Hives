<?php
session_start();
include 'db_connection.php'; 

if (!isset($_SESSION['seller_id'])) {
    die("Error: User is not logged in.");
}

$user_id = $_SESSION['seller_id'];

$error=array();
$query = "SELECT * FROM sellers WHERE seller_id = $user_id";
$result=mysqli_query($conn,$query);
$data=mysqli_fetch_array($result);
$current= $data['password'];
if(isset($_POST['change_password']))
{
    $curr=$_POST['current_password'];
    $new=$_POST['new_password'];
    $conf=$_POST['confirm_password'];

if($current != $curr && $new != $conf)
{
    $error['u'] = "Current Password Wrong";
    $error['c'] = "Confirm Password Wrong";
}

elseif($current != $curr)
{
    $error['u'] = "Current Password Wrong";

}
elseif($new != $conf)
{
    $error['c'] = "Confirm Password Wrong"; 

}
else
{
     $query = "UPDATE sellers SET password='$new' WHERE seller_id=$user_id";
        mysqli_query($conn, $query);
        echo "<script>
                alert('PASSWORD CHANGED SUCCESSFULLY');
               window.location.href='seller_profile.php'; 
              </script>";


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
            
                <form method="post" class="bg-white p-4 rounded shadow mt-4">
                    <h2 class="text-center mb-4">Change Password</h2>
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required>
                        <?php if(isset($error['u'])){ echo"<p  class='alert alert-danger alert-sm'>"."*".$error['u']."</p>";}?>

                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" id="new_password" name="new_password" class="form-control" >
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" >
                        <?php if(isset($error['c'])){ echo"<p  class='alert alert-danger alert-sm'>"."*".$error['c']."</p>";}?>

                    </div>
                    <div class="mb-3">
                            <a href="pass_email.php" >Forgot Password ?</a>
                </div>


                    <button type="submit" class="btn btn-warning w-100" name="change_password">Change Password</button>
                </form>
            </div>
        </div>
    </div>
   
    </body>
    </html>
