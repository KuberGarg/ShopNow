<?php
require 'db.php';
if (!session_id()) session_start();
header('Content-Type: application/json');

$session_id = session_id();

$sql = "SELECT cart.id, cart.quantity, products.id AS product_id, products.name, products.price, products.image
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.session_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $session_id);
$stmt->execute();
$result = $stmt->get_result();

$cart = [];
$total = 0.0;
while($row = $result->fetch_assoc()){
    $row['subtotal'] = (float)$row['price'] * (int)$row['quantity'];
    $total += $row['subtotal'];
    $cart[] = $row;
}
echo json_encode(['items' => $cart, 'total' => $total]);
?>
