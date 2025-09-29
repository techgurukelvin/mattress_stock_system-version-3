<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home - Mattress Stock System</title>
  <style>
    body { 
      font-family: 'Segoe UI', Arial, sans-serif; 
      margin:0; padding:0; 
      background:#f4f4f9;
      color:#333;
    }
    .hero {
      background: linear-gradient(to right, #007bff, #0056b3);
      color:white;
      padding:60px 20px;
      text-align:center;
    }
    .hero h1 {
      font-size:40px;
      margin:0 0 10px;
    }
    .hero p {
      font-size:18px;
      margin:0;
    }
    .container {
      text-align:center;
      margin-top:40px;
    }
    .card {
      display:inline-block;
      background:white;
      padding:20px 30px;
      margin:15px;
      border-radius:10px;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.2s;
      width:200px;
    }
    .card:hover { transform: scale(1.05); }
    .card a {
      display:block;
      text-decoration:none;
      font-weight:bold;
      margin-top:10px;
      padding:10px;
      background:#007bff;
      color:white;
      border-radius:5px;
    }
    .card a:hover { background:#0056b3; }
    .footer {
      margin-top:50px;
      padding:20px;
      background:#007bff;
      color:white;
      text-align:center;
    }
  </style>
</head>
<body>
  <div class="hero">
    <h1>🛏️ Mattress Stock Management</h1>
    <p>Track your inventory with ease and accuracy</p>
  </div>

  <div class="container">
    <?php if (isset($_SESSION["username"])): ?>
      <div class="card">
        <h3>👤 Welcome</h3>
        <p><?php echo htmlspecialchars($_SESSION["username"]); ?></p>
        <a href="dashboard.php">Go to Dashboard</a>
      </div>
      <div class="card">
        <h3>🚪 Logout</h3>
        <p>End your session securely</p>
        <a href="logout.php">Logout</a>
      </div>
    <?php else: ?>
      <div class="card">
        <h3>🔑 Login</h3>
        <p>Access your account</p>
        <a href="login.php">Login</a>
      </div>
      <div class="card">
        <h3>📝 Sign Up</h3>
        <p>Create a new account</p>
        <a href="signup.php">Sign Up</a>
      </div>
    <?php endif; ?>
  </div>

  <div class="footer">
    <p>© <?php echo date("Y"); ?> Mattress Stock System | Developed by Kelvin</p>
  </div>
</body>
</html>
