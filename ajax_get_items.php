<?php
session_start();
header('Content-Type: application/json');
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['items' => []]);
    exit();
}

$wishlist_id = $_GET['wishlist_id'];

$wishlist = mysqli_fetch_assoc(mysqli_query($conn, "SELECT list_name FROM Wishlist WHERE wishlist_id='$wishlist_id'"));

$result = mysqli_query($conn, "
    SELECT gi.* FROM GiftItem gi
    JOIN WishlistItem wi ON gi.item_id = wi.item_id
    WHERE wi.wishlist_id='$wishlist_id'
");

$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

echo json_encode(['wishlist_name' => $wishlist['list_name'], 'items' => $items]);
?>