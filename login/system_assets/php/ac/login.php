<?php

$ini_path = "../../";
require_once "../../../../core/php/database.php";

//TEST VARIABLES
//$username = "javier.pech24@gmail.com";
//$password = md5("JKPP0623");
$username = trim($username);
$password = trim($password);

$password = md5($password);

$sql = "SELECT users.*, user_type.user_type
FROM users
INNER JOIN user_type ON user_type.id_user_type = users.id_user_type
WHERE BINARY email = '$username' AND BINARY password = '$password' AND users.status=1";

$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query)>0){
    
    //FETCH DB RETURNING RECORD
    $row = mysqli_fetch_assoc($query);
    
    //INIT SESSION
    session_start();
    
    $timeNow = date("H:i:s");
    
    //SAVE USER DATA TO SESSION
    $_SESSION["user_id_rec"] = $row["id_user"];
    $_SESSION["user_name_rec"] = $row["f_name"]." ".$row["m_name"]." ".$row["l_name"];
    $_SESSION["user_email_rec"] = $row["email"];
    $_SESSION["user_img_rec"] = $row["img"];
    $_SESSION["id_user_type_rec"] = $row["id_user_type"];
    $_SESSION["user_type_rec"] = $row["user_type"];
    $_SESSION["user_last_activity"] = $timeNow;
    
    $response["success"] = 1;
    $response["t"] = $row["id_user_type"];
}else{
    $response["success"] = 0;
    $response["message"] = "Username or password incorrect. Please verify that your credentials are correct and try again!";
}
  
echo json_encode($response);
?>