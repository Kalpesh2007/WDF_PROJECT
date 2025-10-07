<?php
session_start();

function require_login() {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit();
    }
}
require_login();

$user = $_SESSION['user'];

// Optional: fetch profile from profiles table
$stmt = $conn->prepare("SELECT roll_no, department, phone, bio FROM profiles WHERE user_id = ?");
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$prof = $stmt->get_result()->fetch_assoc() ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile - StudentHub</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <h1>Profile</h1>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="index.html">Logout</a>
    </nav>
  </header>

  <div class="container profile-card">
    <h2>Student Details</h2>
    <p><strong>Name:</strong> Prince Patel</p>
    <p><strong>Email:</strong> prince@charusat.edu.in</p>
    <p><strong>Department:</strong> IT</p>
  </div>

  <footer>&copy; 2025 StudentHub</footer>
</body>
</html>
