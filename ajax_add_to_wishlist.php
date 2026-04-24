<?php
session_start();
header('Content-Type: application/json');
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$wishlist_id = $_POST['wishlist_id'];
$item_id = $_POST['item_id'];

$check = mysqli_query($conn, "SELECT * FROM WishlistItem WHERE wishlist_id='$wishlist_id' AND item_id='$item_id'");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(['success' => false, 'message' => 'Item already in wishlist']);
} else {
    mysqli_query($conn, "INSERT INTO WishlistItem (wishlist_id, item_id) VALUES ('$wishlist_id', '$item_id')");
    echo json_encode(['success' => true, 'message' => 'Added to wishlist']);
}
?>