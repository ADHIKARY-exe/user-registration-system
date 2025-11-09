<?php
// login.php
require_once 'inc/config.php';
require_once 'inc/functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameOrEmail = trim($_POST['username_or_email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usernameOrEmail === '' || $password === '') {
        $errors[] = 'Please enter username/email and password.';
    } else {
        $stmt = $mysqli->prepare("SELECT id, username, password FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param('ss', $usernameOrEmail, $usernameOrEmail);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $username, $hash);
            $stmt->fetch();
            if (password_verify($password, $hash)) {
                // Successful login
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                secure_session_regenerate();
                header('Location: profile.php');
                exit;
            } else {
                $errors[] = 'Incorrect password.';
            }
        } else {
            $errors[] = 'User not found.';
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
  <div class="topnav">
    <a href="index.php">Home</a>
    <a href="register.php">Register</a>
  </div>

  <h2>Login</h2>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <ul><?php foreach ($errors as $e) echo "<li>" . e($e) . "</li>"; ?></ul>
    </div>
  <?php endif; ?>

  <form method="post" action="login.php">
    <label>Username or Email</label>
    <input type="text" name="username_or_email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
  </form>
</div>
</body>
</html>
