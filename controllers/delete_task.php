<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
$task_id=  htmlspecialchars(trim( $_POST['task_id']));
 
$sql = "DELETE FROM`tasks` WHERE id=$task_id";

 $res=mysqli_query($conn,$sql);
 if($res){
    $_SESSION['success']= "task is delete successfuly";
    header("location: index.php");
 }
 die("404 - Page not found");
}