<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: landing.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>To-Do List</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>
<body>
  <div class="top-right">
    <span style="margin-right:10px;">👋 Hello, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    <a href="logout.php" class="login-btn">Logout</a>
  </div>

  <div class="glass-container">
    <header>
      <h1>To Do List</h1>
    </header>

    <form>
      <input type="text" class="todo-input" placeholder="Add a task..." />
      <button class="todo-button" type="submit">
        <i class="fas fa-plus-circle"></i>
      </button>
    </form>
    <div class="select">
      <select name="todos" class="filter-todo">
        <option value="all">All</option>
        <option value="completed">Completed</option>
        <option value="incomplete">Incomplete</option>
      </select>
    </div>
    <div class="todo-container">
      <ul class="todo-list"></ul>
    </div>
  </div>

  <script src="script.js"></script>
</body>
</html>
