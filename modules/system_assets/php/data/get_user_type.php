<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$data = array();
$sql = "SELECT * FROM user_type WHERE id_user_type!=1 ORDER BY user_type ASC";
$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query) > 0){
    
    while($row = mysqli_fetch_assoc($query)){
        array_push($data, array("id_u" => $row["id_user_type"], "u_type" => $row["user_type"]));
    }
    $response["data"] = $data;
    $response["success"] = 1;
}else{    
    $response["success"] = 0;
    $response["message"] = "An error occurred while loading user types. User creation has been disabled.";
}

echo json_encode($response);

?>