<?php

//DESTROY SESSION
session_start();
session_unset();
session_destroy();

$response["success"] = 1;
  
echo json_encode($response);
?>