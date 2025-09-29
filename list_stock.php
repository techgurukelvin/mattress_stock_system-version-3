<?php
session_start();
require_once "config.php";

// Fetch records
$result = $mysqli->query("SELECT * FROM stock ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Stock Records</title>
</head>
<body>
  <h2>Stock Records</h2>
  <a href="dashboard.php">⬅ Back to Dashboard</a>
  <table border="1" cellpadding="8">
    <tr>
      <th>ID</th>
      <th>Mattress ID</th>
      <th>Dimension</th>
      <th>Brand</th>
      <th>Quality</th>
      <th>Quantity</th>
      <th>Unit Price</th>
      <th>Action</th>
      <th>Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['mattress_id']; ?></td>
      <td><?php echo $row['dimension']; ?></td>
      <td><?php echo $row['brand']; ?></td>
      <td><?php echo $row['quality']; ?></td>
      <td><?php echo $row['quantity']; ?></td>
      <td><?php echo $row['unit_price']; ?></td>
      <td><?php echo $row['action_type']; ?></td>
      <td><?php echo $row['created_at']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
