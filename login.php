<?php
session_start();
require __DIR__ . '/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $isLogin = $_POST['isLogin'] === 'true';

    if ($isLogin) {
        // Login
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit;
        } else {
            $message = "Invalid username or password.";
        }
    } else {
        // Sign up
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $message = "Username already taken.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hashedPassword]);
            $message = "Account created! Please log in.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - To Do App</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="top-right">
    <a href="landing.php" class="login-btn">Back</a>
  </div>

  <div class="login-glass">
    <h2 id="form-title">Log In</h2> <br>
    <p class="login-subtext" id="form-subtext">
      Welcome back! Please login to your account.
    </p>

    <?php if ($message): ?>
      <p style="color:red;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form class="login-form" id="auth-form" method="POST">
      <input type="hidden" name="isLogin" id="isLogin" value="true">
      <input type="text" name="username" placeholder="Username" class="login-input" required />
      <input type="password" name="password" placeholder="Password" class="login-input" required />
      <button type="submit" class="todo-button login-submit">Log In</button>
    </form>

    <p class="toggle-text" id="toggle-text">
      Don't have an account?
      <a href="#" id="toggle-link">Sign Up</a>
    </p>
  </div>

  <script>
    const toggleLink = document.getElementById("toggle-link");
    const formTitle = document.getElementById("form-title");
    const formSubtext = document.getElementById("form-subtext");
    const submitBtn = document.querySelector(".login-submit");
    const toggleText = document.getElementById("toggle-text");
    const isLoginInput = document.getElementById("isLogin");

    let isLogin = true;

    toggleLink.addEventListener("click", (e) => {
      e.preventDefault();
      isLogin = !isLogin;
      isLoginInput.value = isLogin;
      formTitle.textContent = isLogin ? "Log In" : "Sign Up";
      formSubtext.textContent = isLogin
        ? "Welcome back! Please login to your account."
        : "Create an account to get started!";
      submitBtn.textContent = isLogin ? "Log In" : "Sign Up";
      toggleText.innerHTML = isLogin
        ? `Don't have an account? <a href="#" id="toggle-link">Sign Up</a>`
        : `Already have an account? <a href="#" id="toggle-link">Log In</a>`;

      document.getElementById("toggle-link").addEventListener("click", (e) => {
        toggleLink.click();
      });
    });
  </script>
</body>
</html>
