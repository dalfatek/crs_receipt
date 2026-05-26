<?php

include_once "../../../../core/php/database.php";

$sql="SELECT * FROM recover_request WHERE code = '$code' AND active_code = 1";

$query=mysqli_query($conn,$sql);

if (mysqli_num_rows($query)>0){
    $row = mysqli_fetch_assoc($query);
    $username = $row["user_email"];
    if($query){
        
        $response["success"] = 1;
        $response["User"]=$username;
        $response["Code"]=$code;
    }else{
        $response["success"] = 0;
        $response["message"] = "Security code couldn't be created";
    }
}else{
    $response["success"] = 0;
    $response["message"] = "Username couldn't be found as a valid user for the system";
}

echo json_encode($response);

?>