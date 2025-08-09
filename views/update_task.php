<?php
require_once("./database/connection.php");

if (isset($_GET['task_id'])) {
  $id = $_GET['task_id'];
  $sql = "SELECT * FROM `tasks` WHERE id=$id";
  $res = mysqli_query($conn, $sql);
  $task = mysqli_fetch_assoc($res);
} else {
  die("Bad request");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Update Task - Eraasoft</title>
  <?php include("./inc/link.php"); ?>
  <link rel="stylesheet" href="./assets/update_task.css">
</head>
<body>
  <?php include("./inc/nav.php"); ?>

  <!-- Page Header -->
  <div class="page-header">
    <div class="container">
      <h1 class="mb-0">
        <i class="fas fa-edit me-3"></i>Update Task
      </h1>
      <p class="mb-0 mt-2 opacity-75">Modify your existing task details and keep everything up to date</p>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container main-content">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="index.php">
            <i class="fas fa-home me-1"></i>Dashboard
          </a>
        </li>
        <li class="breadcrumb-item">
          <a href="index.php">Tasks</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Update Task</li>
      </ol>
    </nav>

    <div class="form-container">
      <!-- Task Info Badge -->
      <div class="task-info-badge">
        <h6><i class="fas fa-info-circle me-2"></i>Task Information</h6>
        <div class="row">
          <div class="col-md-6">
            <small><strong>Task ID:</strong> <?= $task['id'] ?></small>
          </div>
          <div class="col-md-6">
            <small><strong>Created:</strong> <?= $task['created_at'] ?></small>
          </div>
        </div>
      </div>

      <div class="text-center mb-4">
        <i class="fas fa-edit task-icon"></i>
        <h2 class="mb-0">Update Task</h2>
        <p class="text-muted">Modify the details below to update your task</p>
      </div>

      <form action="index.php?page=update_task" method="POST">
        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">

        <div class="mb-4">
          <label for="taskInput" class="form-label">
            <i class="fas fa-tasks me-2"></i>Task Description
          </label>
          <input 
            type="text" 
            class="form-control" 
            id="taskInput" 
            name="title" 
            placeholder="Enter a clear and descriptive task..." 
            maxlength="255"
            value="<?= $task['title'] ?>"
          />
        </div>

        <div class="mb-4">
          <label for="taskPriority" class="form-label">
            <i class="fas fa-flag me-2"></i>Priority Level
          </label>
        <select class="form-control"  name="priority" id="taskPriority">
  <option value="">Select priority level</option>
  <option value="high" <?= $task['priorty'] == "high" ? "selected" : "" ?>>High Priority</option>
  <option value="medium" <?= $task['priorty'] == "medium" ?  "selected" : '' ?>>Medium Priority</option>
  <option value="low" <?= $task['priorty'] == "low" ?  "selected" : '' ?>>Low Priority</option>
</select>

        
          

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
          <a href="index.php" class="btn btn-secondary me-md-2">
            <i class="fas fa-times me-2"></i>Cancel
          </a>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-2"></i>Update Task
          </button>
        </div>
      </form>
    </div>
  </div>

  <?php include("./inc/footer.php"); ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
