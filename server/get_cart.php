<?php
require 'db.php';
session_start();
$session_id = session_id();

$sql = "SELECT cart.id, cart.quantity, products.name, products.price, products.image
        FROM cart 
        JOIN products ON cart.product_id = products.id
        WHERE session_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $session_id);
$stmt->execute();
$result = $stmt->get_result();

$cart = [];
while ($row = $result->fetch_assoc()) {
    $row['total'] = $row['price'] * $row['quantity'];
    $cart[] = $row;
}

echo json_encode($cart);
$conn->close();
?>
