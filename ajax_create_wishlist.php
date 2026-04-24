<?php
session_start();
header('Content-Type: application/json');
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];
$list_name = $_POST['list_name'];

if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
    $image_data = addslashes(file_get_contents($_FILES['cover_image']['tmp_name']));
    mysqli_query($conn, "INSERT INTO Wishlist (user_id, list_name, cover_image_data) VALUES ('$user_id', '$list_name', '$image_data')");
} else {
    mysqli_query($conn, "INSERT INTO Wishlist (user_id, list_name) VALUES ('$user_id', '$list_name')");
}

echo json_encode(['success' => true, 'message' => 'Wishlist created']);
?>