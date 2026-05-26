<?php
extract($_POST);
extract($_GET);

switch($opt){
    case 1://LOAD ACCOUNTS
        include_once '../data/get_users.php';
        break;
    case 2:
        include_once '../data/get_user_type.php';
        break;
    case 3:
        include_once '../ac/update_user_status.php';
        break;
    case 4:
        include_once '../ac/new_user.php';
        break;
    case 5:
        include_once '../ac/update_password.php';
        break;
    case 6:
        include_once '../ac/edit_user.php';
        break;
}

?>