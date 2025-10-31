<?php
require 'db.php';
if (!session_id()) session_start();
header('Content-Type: application/json');

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
if (!$id) {
    echo json_encode(['error' => 'Invalid id']);
    exit;
}
if ($quantity < 1) $quantity = 1;
$stmt = $conn->prepare('UPDATE cart SET quantity = ? WHERE id = ?');
$stmt->bind_param('ii', $quantity, $id);
$ok = $stmt->execute();
echo json_encode(['success' => $ok]);
?>
