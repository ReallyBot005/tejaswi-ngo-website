<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
$admin_password = "@admin123";

if (isset($_POST['password'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['admin'] = true;
        header("Location: admin-panel.php");
        exit();
    } else {
        $error = "Incorrect password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login - TEJASWI NGO</title>
  <style>
    body {
      font-family: Poppins, sans-serif;
      background: #eef2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .login-box {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    input[type="password"] {
      padding: 10px;
      margin: 10px 0;
      width: 100%;
    }
    input[type="submit"] {
      background: #005a87;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    .error {
      color: red;
    }
  </style>
</head>
<body>
  <nav class="navbar">
  <div class="navbar-logo">TEJASWI NGO</div>
  <div class="navbar-toggle" id="mobile-menu">&#9776;</div>
  <ul class="navbar-links" id="navbar-links">
    <li><a href="index.html">Home</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="donate.html">Donate</a></li>
    <li><a href="index.html#volunteer">Volunteer</a></li>
    <li><a href="login.php">Admin</a></li>
  </ul>
</nav>

  <div class="login-box">
    <h2>Admin Login</h2>
    <form method="POST">
      <input type="password" name="password" placeholder="Enter admin password" required />
      <br>
      <input type="submit" value="Login">
    </form>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
  </div>
  <script>
  const toggle = document.getElementById('menu-toggle');
  const nav = document.getElementById('navbar');

  toggle.addEventListener('click', () => {
    nav.querySelector('ul').classList.toggle('show');
  });
</script>
</body>
</html>
