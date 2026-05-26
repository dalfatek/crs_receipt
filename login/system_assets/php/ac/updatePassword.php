<?php

include_once "../../../../core/php/database.php";

$sql="SELECT * FROM recover_request WHERE user_email = '$hiddenuser' AND active_code = 1";

$query=mysqli_query($conn,$sql);

if (mysqli_num_rows($query)>0){
    if ($nPwd == $nPwdConfirm){
        $password = md5($nPwdConfirm);
        $sql="UPDATE users SET password = '$password' WHERE email = '$hiddenuser'";
        $query = mysqli_query($conn,$sql);
        if($query){
            $response["success"] = 1;
            //change the status of code to used
            $sql="UPDATE recover_request SET active_code = 0 WHERE code = '$hcode' AND active_code = 1";
            $query = mysqli_query($conn,$sql);
            $response["sql"]=$sql;
        }else{
            $response["success"] = 0;
            $response["message"] = "There was an error during recovery";
        }
    }
    else{
        $response["success"] = 0;
        $response["message"] = "Password don't match";
    }
    
    
}else{
    $response["success"] = 0;
    $response["message"] = "Username couldn't be found as a valid user for the system";
}

echo json_encode($response);

?>