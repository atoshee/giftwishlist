<?php
session_start();
header('Content-Type: application/json');
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$item_id = $_POST['item_id'];
$wishlist_id = $_POST['wishlist_id'];

mysqli_query($conn, "DELETE FROM WishlistItem WHERE item_id='$item_id' AND wishlist_id='$wishlist_id'");
echo json_encode(['success' => true, 'message' => 'Item removed']);
?>