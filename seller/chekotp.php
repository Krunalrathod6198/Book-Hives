<?php

 $veri_otp=$_POST['v_otp'];
  $otp=$_POST['otp'];
             
    if($veri_otp != $otp)
    {
        echo "<script>alert('OTP IS NOT VALID PLEASE GO BACK');</script>";
       
  
  
    }
    else
    {

  
    


         header("location:seller_login.php");

    }
    ?>