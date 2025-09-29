<?php
// Show errors during development
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "config.php";

// Fetch stock records
$sql = "SELECT s.id, s.dimension, s.brand, s.quality, s.quantity, 
               s.action_type, s.created_at, u.username
        FROM stock s
        JOIN users u ON s.user_id = u.id
        ORDER BY s.created_at DESC";
$result = $mysqli->query($sql);
if (!$result) {
    die("Query failed: " . $mysqli->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Stock Records</title>
  <!-- ✅ Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Mattress Stock System</a>
    <div class="d-flex">
      <span class="navbar-text text-white me-3">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?> 👋</span>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">

  <!-- ✅ Success Message -->
  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      ✅ Record saved successfully!
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- ✅ Stock Records Table -->
  <div class="card shadow">
    <div class="card-header bg-primary text-white">📦 Stock Records</div>
    <div class="card-body">
      <table class="table table-striped table-hover">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Dimension</th>
            <th>Brand</th>
            <th>Quality</th>
            <th>Quantity</th>
            <th>Action</th>
            <th>User</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo $row['dimension']; ?></td>
              <td><?php echo $row['brand']; ?></td>
              <td><?php echo $row['quality']; ?></td>
              <td><?php echo $row['quantity']; ?></td>
              <td><?php echo $row['action_type']; ?></td>
              <td><?php echo htmlspecialchars($row['username']); ?></td>
              <td><?php echo $row['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="8" class="text-center">No records found</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ✅ Back Button -->
  <div class="mt-3 text-center">
    <a href="dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
  </div>

</div>

</body>
</html>
