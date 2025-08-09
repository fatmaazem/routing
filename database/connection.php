<?php
require_once('./config/env.php');
$conn =mysqli_connect( DB_HOST, DB_USERNAME,DB_PASSWORD, DB_NAME );
if(!$conn){
    die("Erorr 500");
}
//var_dump($conn);