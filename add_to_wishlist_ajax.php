<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $wishlist_id = $_POST['wishlist_id'];
    $item_id = $_POST['item_id'];
    
    // Check if already exists
    $check = mysqli_query($conn, "SELECT * FROM WishlistItem WHERE wishlist_id='$wishlist_id' AND item_id='$item_id'");
    
    if(mysqli_num_rows($check) > 0) {
        echo json_encode(['success' => false, 'message' => 'Item already in this wishlist!']);
    } else {
        $sql = "INSERT INTO WishlistItem (wishlist_id, item_id) VALUES ('$wishlist_id', '$item_id')";
        if(mysqli_query($conn, $sql)) {
            echo json_encode(['success' => true, 'message' => 'Item added to wishlist successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
        }
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>