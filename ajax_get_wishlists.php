<?php
session_start();
header('Content-Type: application/json');
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM Wishlist WHERE user_id='{$_SESSION['user_id']}'");
$wishlists = [];
while ($row = mysqli_fetch_assoc($result)) {
    $wishlists[] = ['wishlist_id' => $row['wishlist_id'], 'list_name' => $row['list_name']];
}
echo json_encode($wishlists);
?>