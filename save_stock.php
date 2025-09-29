
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?err=' . urlencode('Please log in first.'));
    exit;
}

require_once 'config.php';

// Validate required fields
$fields = ['mattress_id','dimension','brand','quality','quantity','unit_price','action_type'];
foreach ($fields as $f) {
    if (!isset($_POST[$f]) || trim($_POST[$f]) === '') {
        header('Location: stock_form.php?msg=' . urlencode('Please fill in all fields.'));
        exit;
    }
}

$user_id    = $_SESSION['user_id'];
$mattress_id= (int)$_POST['mattress_id'];
$dimension  = trim($_POST['dimension']);
$brand      = trim($_POST['brand']);
$quality    = trim($_POST['quality']);
$quantity   = (int)$_POST['quantity'];
$unit_price = (float)$_POST['unit_price'];
$action     = trim($_POST['action_type']);

// Insert with prepared stmt
$stmt = $mysqli->prepare("INSERT INTO stock (user_id, mattress_id, dimension, brand, quality, quantity, unit_price, action_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iisssids", $user_id, $mattress_id, $dimension, $brand, $quality, $quantity, $unit_price, $action);

if ($stmt->execute()) {
    header('Location: stock_form.php?msg=' . urlencode('Stock saved successfully.'));
    exit;
} else {
    header('Location: stock_form.php?msg=' . urlencode('Error saving stock.'));
    exit;
}