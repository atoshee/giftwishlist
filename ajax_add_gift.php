<?php
session_start();
header('Content-Type: application/json');
include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$price = mysqli_real_escape_string($conn, $_POST['price']);
$image_url = mysqli_real_escape_string($conn, $_POST['image_url']);
$product_link = mysqli_real_escape_string($conn, $_POST['product_link']);

$sql = "INSERT INTO GiftItem (product_name, description, price, image_url, product_link) 
        VALUES ('$product_name', '$description', '$price', '$image_url', '$product_link')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true, 'message' => 'Gift item added successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}
?>