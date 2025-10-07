<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<script>window.location.href='dashboard.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - StudentHub</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header class="site-header">
    <h1>StudentHub</h1>
    <nav>
      <a href="index.html">Home</a>
      <a href="register.php">Register</a>
    </nav>
  </header>

  <div class="container">
    <h2>Login</h2>
    <form method="POST">
      <label>Email</label>
      <input type="email" name="email" required />

      <label>Password</label>
      <input type="password" name="password" required />

      <button type="submit">Login</button>
    </form>
  </div>

  <footer>&copy; 2025 StudentHub</footer>
</body>
</html>
