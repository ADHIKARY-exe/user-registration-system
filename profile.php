<?php
// profile.php
require_once 'inc/config.php';
require_once 'inc/functions.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$stmt = $mysqli->prepare("SELECT username, email, gender, created_at FROM users WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($username, $email, $gender, $created_at);
$stmt->fetch();
$stmt->close();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Profile</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
  <div class="topnav">
    <a href="index.php">Home</a>
    <a href="logout.php">Logout</a>
  </div>

  <h2>Welcome, <?php echo e($username); ?></h2>

  <p><strong>Username:</strong> <?php echo e($username); ?></p>
  <p><strong>Email:</strong> <?php echo e($email); ?></p>
  <p><strong>Gender:</strong> <?php echo e($gender ?: 'Not specified'); ?></p>
  <p><strong>Member since:</strong> <?php echo e($created_at); ?></p>
</div>
</body>
</html>
