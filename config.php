<?php
// Database connection
$host = "localhost";
$user = "root";       // default XAMPP username
$pass = "";           // default XAMPP password is empty
$db   = "mattress_db"; // make sure this DB exists

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}
?>


