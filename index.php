<?php
session_start();
require_once "./database/connection.php";
require_once "./helper/helper.php";
require_once "./helper/validation.php";

$page = $_GET['page'] ?? "home";

switch ($page) {
    case 'home':
        include './views/home.php';
        break;

    case 'create_task':
        include './views/create_task.php';
        break;

    case 'store_task':
        include './controllers/store_task.php';
        break;

    case 'edit-task':
        include './views/update_task.php';
        break;
 case 'update_task':
        include './controllers/update_task.php';
        break;

         case 'delete_task':
        include './controllers/delete_task.php';
        break;

 
}   
?>
