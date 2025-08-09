<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = htmlspecialchars(trim($_POST['title']));
  $priority = htmlspecialchars(trim($_POST['priority']));
  $task_id = $_POST['task_id']; 
  $sql = "UPDATE `tasks` SET title='$title', priorty='$priority' WHERE id=$task_id";
  $res = mysqli_query($conn, $sql);

  if ($res) {
    $_SESSION['success'] = "Task updated successfully.";
    header("Location:index.php");
    exit;
  } else {
    die("Error in update query: " . mysqli_error($conn));
  }
}

die("404 - Page not found");
