
<?php
// session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?err=' . urlencode('Please log in first.'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Stock</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <div class="container">
    <div class="nav">
      <a class="button" href="stock_form.php">Add Stock</a>
      <a class="button" href="list_stock.php">View Stock</a>
      <a class="button" href="logout.php">Logout</a>
    </div>
    <h2>Mattress Stock Entry</h2>
    <?php if (!empty($_GET['msg'])): ?>
      <div class="msg"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>
    <form method="POST" action="save_stock.php">
      <input type="number" name="mattress_id" placeholder="Mattress ID" required />

      <select name="dimension" required>
        <option value="" disabled selected>-- Select Dimension --</option>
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

      <select name="brand" required>
        <option value="" disabled selected>-- Select Brand --</option>
        <option value="Salama">Salama</option>
        <option value="Sunshine">Sunshine</option>
        <option value="Rafiki Fiber">Rafiki Fiber</option>
        <option value="Fiber">Fiber</option>
      </select>

      <select name="quality" required>
        <option value="" disabled selected>-- Select Quality --</option>
        <option value="Standard">Standard</option>
        <option value="Medium">Medium</option>
        <option value="High">High</option>
      </select>

      <input type="number" name="quantity" placeholder="Quantity" required min="1" />
      <input type="number" step="0.01" name="unit_price" placeholder="Unit Price" required min="0" />

      <select name="action_type" required>
        <option value="" disabled selected>-- Select Action --</option>
        <option value="IN">IN (Purchase)</option>
        <option value="OUT">OUT (Sale)</option>
        <option value="RETURN">RETURN</option>
      </select>

      <button type="submit">Save Record</button>
    </form>
    <footer><span class="small">Logged in as <?php echo htmlspecialchars($_SESSION['username']); ?></span></footer>
  </div>
</body>
</html>
