<?php
session_start();
include 'db_connection.php'; 



if(isset($_POST['change_password']))
{
    $new=$_POST['new_password'];
    $conf=$_POST['confirm_password'];



if($new != $conf)
{
    $error['c'] = "Confirm Password Wrong"; 

}
else
{
    
$user_id = $_POST['user'];
echo $user_id;
$error=array();
$query = "SELECT * FROM sellers WHERE sellername='$user_id'";
$result=mysqli_query($conn,$query);
$data=mysqli_fetch_array($result);
$current= $data['password'];
     $query = "UPDATE sellers SET password='$new' WHERE sellername='$user_id'";
        mysqli_query($conn, $query);
        echo "<script>
                alert('PASSWORD CHANGED SUCCESSFULLY');
               window.location.href='seller_login.php'; 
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
                        <label  class="form-label">User Name</label>
                        <input type="text" id="new_password" name="user" class="form-control" >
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
                    <div>
                        <a href="seller_login.php">You Went Back?</a>
                    </div>
                   <br>


                    <button type="submit" class="btn btn-warning w-100" name="change_password">Change Password</button>
                </form>
            </div>
        </div>
    </div>
   
    </body>
    </html>