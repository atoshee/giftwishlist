<?php
session_start();
header('Content-Type: application/json');
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$id = $_POST['wishlist_id'];
mysqli_query($conn, "DELETE FROM Wishlist WHERE wishlist_id='$id' AND user_id='{$_SESSION['user_id']}'");
echo json_encode(['success' => true, 'message' => 'Wishlist deleted']);
?>