<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['wishlist_id']) && isset($_GET['item_id'])) {
    $wishlist_id = $_GET['wishlist_id'];
    $item_id = $_GET['item_id'];
    
    $sql = "DELETE FROM WishlistItem WHERE wishlist_id='$wishlist_id' AND item_id='$item_id'";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: wishlist_details.php?id=" . $wishlist_id . "&removed=1");
    } else {
        header("Location: wishlist_details.php?id=" . $wishlist_id . "&error=1");
    }
} else {
    header("Location: dashboard.php");
}
?>