<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<script>alert('Registration successful!');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register - StudentHub</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header class="site-header">
    <h1>StudentHub</h1>
    <nav>
      <a href="index.html">Home</a>
      <a href="login.php">Login</a>
    </nav>
  </header>

  <div class="container">
    <h2>Student Registration</h2>
    <form method="POST">
      <label>Full Name</label>
      <input type="text" name="name" required />

      <label>Email</label>
      <input type="email" name="email" required />

      <label>Password</label>
      <input type="password" name="password" required />

      <label>Department</label>
      <select name="department" required>
        <option>IT</option>
        <option>CE</option>
        <option>EC</option>
      </select>

      <button type="submit">Register</button>
    </form>
  </div>

  <footer>&copy; 2025 StudentHub</footer>
</body>
</html>
