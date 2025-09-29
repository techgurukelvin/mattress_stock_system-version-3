<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION["username"]) || !isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "config.php";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dimension   = trim($_POST['dimension'] ?? '');
    $brand       = trim($_POST['brand'] ?? '');
    $quality     = trim($_POST['quality'] ?? '');
    $quantity    = (int)($_POST['quantity'] ?? 0);
    $action      = trim($_POST['action_type'] ?? '');
    $user_id     = (int)$_SESSION['user_id'];

    $sql = "INSERT INTO stock (dimension, brand, quality, quantity, action_type, user_id)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssisi", $dimension, $brand, $quality, $quantity, $action, $user_id);
        if ($stmt->execute()) {
            header("Location: records.php?success=1");
            exit();
        } else {
            die("Error saving: " . $stmt->error);
        }
    } else {
        die("Prepare failed: " . $mysqli->error);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Stock</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">⬅ Back to Dashboard</a>
    <div class="d-flex">
      <span class="navbar-text text-white me-3">
        Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?> 👋
      </span>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">➕ Add Stock</div>
    <div class="card-body">
      <form method="POST" class="row g-3">
        <!-- Same form fields as before -->
        <div class="col-md-6">
          <label class="form-label">Dimension</label>
          <select name="dimension" class="form-select" required>
            <option value="">-- Select Dimension --</option>
            <option value="72*8">72*8</option>
            <option value="72*6">72*6</option>
            <option value="60*8">60*8</option>
            <option value="60*6">60*6</option>
            <option value="54*8">54*8</option>
            <option value="54*6">54*6</option>
            <option value="48*8">48*8</option>
            <option value="48*6">48*6</option>
            <option value="42*8">42*8</option>
            <option value="42*6">42*6</option>
            <option value="36*8">36*8</option>
            <option value="36*6">36*6</option>
            <option value="36*4">36*4</option>
            <option value="30*4">30*4</option>
            <option value="30*3">30*3</option>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Brand</label>
          <select name="brand" class="form-select" required>
            <option value="">-- Select Brand --</option>
            <option value="Salama">Salama</option>
            <option value="Sunshine">Sunshine</option>
            <option value="Fiber">Fiber</option>
            <option value="Rafiki Fiber">Rafiki Fiber</option>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Quality</label>
          <select name="quality" class="form-select" required>
            <option value="">-- Select Quality --</option>
            <option value="Standard">Standard</option>
            <option value="Medium">Medium</option>
            <option value="High Quality">High Quality</option>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Quantity</label>
          <input type="number" name="quantity" class="form-control" required>
        </div>

        <div class="col-md-12">
          <label class="form-label">Action</label>
          <select name="action_type" class="form-select" required>
            <option value="">-- Select Action --</option>
            <option value="IN">IN (Purchase)</option>
            <option value="OUT">OUT (Sale)</option>
            <option value="RETURN">RETURN</option>
          </select>
        </div>

        <div class="col-12">
          <button type="submit" class="btn btn-success w-100">💾 Save Record</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
