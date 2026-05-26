<?php

date_default_timezone_set('America/Belize');
$date = date('Y/m/d H:i:s');

include_once "../../../../core/php/database.php";
include_once "../../../../core/php/functions.php";

$sql="SELECT * FROM users WHERE BINARY email = '$recoverEmail'";

$query=mysqli_query($conn,$sql);

if (mysqli_num_rows($query)>0){
    $digits = 5;
    $code = rand(pow(10, $digits-1), pow(10, $digits)-1);
    $datenow=date("Y-m-d");
    
    //count instances per day of requests
    $sql="SELECT * FROM recover_request WHERE DATE(timestamp) = '$datenow'";
    $response["test"]=$sql;
    $query = mysqli_query($conn,$sql);
    
    if(mysqli_num_rows($query) < 3){

            $sql="INSERT INTO recover_request (code,user_email,timestamp) VALUES ($code,'$recoverEmail','$date')";

            $query = mysqli_query($conn,$sql);
            if($query){
                $to = $recoverEmail;
                $subject = "Recovery Code for CRS";
                $message = "<html><body>";
                $message .= "<div style='width: 600px;height: 450px;background-color: #F6F6F6'>";
                //<div style='width: 158px; margin: 0 auto;padding-top:20px;'><img src='cid:my-attach' alt='CRSlogo' /></div>";
                $message .= "<div style='background-color: white;width: 500px;height: 350px;margin: 0 auto;'><h1 style='text-align: center;'>CRS Password Reset</h1><p style='padding: 15px;text-align: center;'>Seems like you have forgot your password for CRS. If this is true click below to reset your password using the security code provided here.</p>";
                $message .= "<div style='background-color: lightslategray;width: 500px;height: 60px;text-align: center;margin: 0 auto;margin-bottom: 10px;color:white;'><p>Security Code:</p><strong>". $code."</strong></div>";
                $message .="<a href ='https://codeit.cemjc.edu.bz/crsv2/login/recover.html'>Click here</a> to enter the security code ";
                $message .= "<br><a href='#'  style='background-color: #3598DC;border: none;color: white;padding: 15px 32px;text-align: center;text-decoration: none;display: inline-block;font-size: 16px;margin-left: 170px;cursor: pointer;'>Reset Password</a>";
                $message .= "<p style='padding: 15px;text-align: center;'>If you did't forgot your password you can safely ignore this e-mail.</p></div><p style='text-align: center;color: darkgray;font-size: 12px;'>College Reports System v2<br> All rights reserved<br>2018</p></div>";
                $message .= "</body></html>";



                if(sendEmail($to, $subject, $message))
                    $response["success"] = 1;
                else{
                    $response["success"] = 0;
                    $response["message"] = "Security code couldn't be sent";
                }
            
            }else{
                $response["success"] = 0;
                $response["message"] = "Security code couldn't be created";
            }
        }else{
            $response["success"] = 0;
            $response["message"] = "Your daily limit has excided";
        }
}
else{
    $response["success"] = 0;
    $response["message"] = "Username couldn't be found as a valid user for the system";
    
}

echo json_encode($response);

?>