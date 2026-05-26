<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$data = array();

$sql = "SELECT users.id_user, users.f_name , users.m_name , users.l_name, user_type.user_type
FROM users
INNER JOIN user_type ON user_type.id_user_type = users.id_user_type
WHERE CONCAT(users.f_name, ' ', users.m_name, ' ', users.l_name) LIKE '%".$query."%'";
$query = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($query)){
    array_push($data, array("id"=>$row["id_user"], "name"=>$row["f_name"]." ".$row["m_name"]." ".$row["l_name"], "type"=> $row["user_type"]));
}

echo json_encode($data);

?>