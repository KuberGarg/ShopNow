<?php
require 'db.php';
if (!session_id()) session_start();
header('Content-Type: application/json');

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
$session_id = session_id();

if (!$product_id) {
    echo json_encode(['error' => 'Missing product ID']);
    exit;
}

// Check if product exists
$checkp = $conn->prepare('SELECT id FROM products WHERE id = ?');
$checkp->bind_param('i', $product_id);
$checkp->execute();
$rp = $checkp->get_result();
if ($rp->num_rows === 0) {
    echo json_encode(['error' => 'Product not found']);
    exit;
}

// If item already in cart for this session, update quantity
$check = $conn->prepare('SELECT id, quantity FROM cart WHERE product_id = ? AND session_id = ?');
$check->bind_param('is', $product_id, $session_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $newQty = $row['quantity'] + $quantity;
    $update = $conn->prepare('UPDATE cart SET quantity = ? WHERE id = ?');
    $update->bind_param('ii', $newQty, $row['id']);
    $ok = $update->execute();
    echo json_encode(['success' => $ok]);
    exit;
} else {
    $stmt = $conn->prepare('INSERT INTO cart (product_id, quantity, session_id) VALUES (?, ?, ?)');
    $stmt->bind_param('iis', $product_id, $quantity, $session_id);
    $ok = $stmt->execute();
    echo json_encode(['success' => $ok]);
    exit;
}
?>
