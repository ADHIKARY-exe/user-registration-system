<?php
// register.php
require_once 'inc/config.php';
require_once 'inc/functions.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $gender = $_POST['gender'] ?? '';

    
    if ($username === '') $errors[] = 'Username is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($password === '') $errors[] = 'Password is required.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if ($gender === '') $errors[] = 'Please select your gender.';

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/", $password)) {
        $errors[] = 'Password must be at least 8 characters long and include uppercase, lowercase, number, and special character.';
    }

    if (empty($errors)) {
        // Check duplicates
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Username or email already taken.';
        } else {
            
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $mysqli->prepare("INSERT INTO users (username, email, gender, password) VALUES (?, ?, ?, ?)");
            $ins->bind_param('ssss', $username, $email, $gender, $hash);
            if ($ins->execute()) {
                $success = '✅ Registration successful. You can now <a href="login.php">login</a>.';
                $username = $email = '';
            } else {
                $errors[] = 'Database error: ' . $mysqli->error;
            }
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
  <div class="topnav">
    <a href="index.php">Home</a>
    <a href="login.php">Login</a>
  </div>

  <h2>Register</h2>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <ul><?php foreach ($errors as $e) echo "<li>" . e($e) . "</li>"; ?></ul>
    </div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
  <?php endif; ?>
  <form method="post" action="register.php">
    <label>Username</label>
    <input type="text" name="username" value="<?php echo e($username ?? ''); ?>" required>
    <label>Email</label>
    <input type="email" name="email" value="<?php echo e($email ?? ''); ?>" required>
    <label>Gender</label>
<select name="gender" required>
  <option value="">-- Select Gender --</option>
  <option value="Male" <?php if(($gender ?? '')==='Male') echo 'selected'; ?>>Male</option>
  <option value="Female" <?php if(($gender ?? '')==='Female') echo 'selected'; ?>>Female</option>
  <option value="Other" <?php if(($gender ?? '')==='Other') echo 'selected'; ?>>Other</option>
</select>
    <label>Password</label>
    <input type="password" name="password"
           required
           pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}"
           title="Must contain at least one uppercase, one lowercase, one number, one special character, and be 8+ characters long.">
    <label>Confirm Password</label>
    <input type="password" name="confirm_password" required>
    <button type="submit">Register</button>
  </form>
</div>
</body>
</html>
