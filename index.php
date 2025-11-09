<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PCA-2 Portal</title>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
  }

  body {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .container {
    background: #ffffff;
    width: 400px;
    text-align: center;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
  }

  h1 {
    color: #222;
    font-size: 26px;
    margin-bottom: 10px;
  }

  p {
    color: #555;
    font-size: 14px;
    margin-bottom: 30px;
  }

  .btn-container {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-bottom: 20px;
  }

  .btn {
    background: #2575fc;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 25px;
    cursor: pointer;
    font-size: 14px;
    transition: 0.3s;
    text-decoration: none;
    font-weight: 600;
  }

  .btn:hover {
    background: #0056d6;
  }

  .footer {
    font-size: 13px;
    color: #666;
  }

  .footer span {
    color: #ff4b2b;
    font-weight: 600;
  }
</style>
</head>
<body>

<div class="container">
  <h1>Simple User Auth System</h1>
  <p> A simple and secure web application built using PHP, MySQL, and Apache. 
     Users can register, log in, and view their profile details safely. 
     This project demonstrates database connectivity, form validation, and session management in action.</p>

  <div class="btn-container">
    <a href="register.php" class="btn">Register</a>
    <a href="login.php" class="btn">Login</a>
    <a href="profile.php" class="btn">Profile</a>
  </div>

  <div class="footer">
    Made by <span>Rajdeep</span>
  </div>
</div>

</body>
</html>
