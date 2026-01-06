<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>To-Do List App - Landing</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="landing.css">
</head>
<body>
  <div class="overlay"></div>

  <header>
    <div class="logo">✅ To-Do List</div>
    <nav>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="index.php" class="login-btn">My Tasks</a>
        <a href="logout.php" class="login-btn">Logout</a>
      <?php else: ?>
        <a href="login.php" class="login-btn">Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="hero">
    <div class="glass-card">
      <h1>Stay Organized, Stay Ahead</h1>
      <p>Manage your tasks effortlessly with our sleek, glassmorphic To-Do app. Add, filter, and complete tasks with just a few clicks.</p>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="index.php" class="cta-btn">Go to My Tasks</a>
      <?php else: ?>
        <a href="login.php" class="cta-btn">Get Started</a>
      <?php endif; ?>
    </div>
  </main>

  <footer>
    <p>© 2025 To-Do List. All Rights Reserved.</p>
  </footer>
</body>
</html>
