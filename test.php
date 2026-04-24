<?php
include 'connect.php';
session_start();

echo "<h2>Dashboard Test</h2>";
echo "Logged in as: " . ($_SESSION['user_name'] ?? 'Not logged in') . "<br>";

$user_id = $_SESSION['user_id'] ?? 0;
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM Wishlist WHERE user_id='$user_id'");
$row = mysqli_fetch_assoc($result);
echo "Number of wishlists: " . $row['count'] . "<br>";

echo "<br>✅ Dashboard should work!";
?>