<?php
session_start();
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Mattress Stock System</a>
    <div class="d-flex">
      <span class="navbar-text text-white me-3">
        Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?> 👋
      </span>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card shadow text-center">
        <div class="card-body">
          <h5 class="card-title">➕ Add Stock</h5>
          <p class="card-text">Add new stock records to the system.</p>
          <a href="add_stock.php" class="btn btn-success">Go to Form</a>
        </div>
      </div>
    </div>
    
    <div class="col-md-6">
      <div class="card shadow text-center">
        <div class="card-body">
          <h5 class="card-title">📦 View Records</h5>
          <p class="card-text">Check stock records in the system.</p>
          <a href="records.php" class="btn btn-secondary">View Records</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
