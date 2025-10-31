<?php
require 'db.php';
session_start();

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];
$session_id = session_id();

// Check if product already in cart
$check = $conn->prepare("SELECT * FROM cart WHERE product_id = ? AND session_id = ?");
$check->bind_param("is", $product_id, $session_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // If exists → update quantity
    $update = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE product_id = ? AND session_id = ?");
    $update->bind_param("iis", $quantity, $product_id, $session_id);
    $update->execute();
} else {
    // Otherwise → insert new item
    $insert = $conn->prepare("INSERT INTO cart (product_id, quantity, session_id) VALUES (?, ?, ?)");
    $insert->bind_param("iis", $product_id, $quantity, $session_id);
    $insert->execute();
}

echo json_encode(["success" => true]);
$conn->close();
?>
