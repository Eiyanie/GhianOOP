<?php
session_start();

// If the user is logged in, redirect them to the dashboard.
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard1.php');
    exit;
}

// If the user is not logged in, display the styled landing page.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Book Collection</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background: #cfe1d9;
      font-family: Arial, sans-serif;
      height: 100vh;
      width: 100vw;
    }

    .container {
      width: 100vw;
      height: 100vh;
      /* Ensure you have container-bg.jpg in your project root or update the path */
      background: url('./container-bg.jpg') center/cover no-repeat;
      border-radius: 0;
      overflow: hidden;
      position: relative;
      display: flex;
      color: white;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      z-index: 10;
      height: 100vh;
      width: 70px;
      background: rgba(15, 15, 15, 0.25);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 20px;
      gap: 25px;
    }

    .sidebar-icon {
      width: 28px;
      height: 28px;
      opacity: 0.8;
      cursor: pointer;
    }

    .main {
      flex: 1;
      /* Ensure you have bg trial.jpg in your project root or update the path */
      background-image: url('bg trial.jpg'); 
      background-size: cover;
      background-position: center;
      padding: 40px;
      position: relative;
    }

    .title {
      font-size: 40px;
      font-weight: bold;
      margin-top: 40px;
    }

    .subtitle {
      margin-top: 10px;
      font-size: 20px;
      opacity: 0.9;
    }

    .platforms {
      margin-top: 60px;
      display: flex;
      gap: 15px;
    }

    .btn {
      background: rgba(0,0,0,0.6);
      padding: 10px 18px;
      border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.3);
      font-size: 14px;
      cursor: pointer;
      /* Added for links */
      color: white; 
      text-decoration: none;
      display: block;
    }

    .login-btn {
      position: absolute;
      top: 20px;
      right: 20px;
      padding: 6px 14px;
      background: rgba(0,0,0,0.5);
      border-radius: 6px;
      border: 1px solid rgba(255,255,255,0.4);
      /* Added for link styling */
      color: white; 
      text-decoration: none;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="sidebar">
    <img class="sidebar-icon" src="https://img.icons8.com/?size=100&id=59852&format=png&color=FFFFFF" />
    <img class="sidebar-icon" src="https://img.icons8.com/?size=100&id=59853&format=png&color=FFFFFF" />
    <img class="sidebar-icon" src="https://img.icons8.com/?size=100&id=59855&format=png&color=FFFFFF" />
  </div>

  <div class="main">
    <a href="login.php" class="login-btn">Login</a>

    <div class="title">MY BOOK COLLECTION</div>
    <div class="subtitle">Log in to track your reading progress.</div>

    <div class="platforms">
      <a href="register.php" class="btn">Register</a>
      <a href="login.php" class="btn">Login</a>
    </div>
  </div>
</div>

</body>
</html>