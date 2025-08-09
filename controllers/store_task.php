<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
$task_title=  htmlspecialchars(trim( $_POST['title']));
 $priority=htmlspecialchars(trim( $_POST['priority']));
$errors=[];
 if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: index.php?page=create_task");
        exit;
    }

$sql = "INSERT INTO `tasks` (title, priorty) VALUES ('$task_title', '$priority')";

 $res=mysqli_query($conn,$sql);
 if($res){
    $_SESSION['success']= "task is create successfuly";
    header("location: index.php");

 }
  die("error");
}

die("404 page not found");