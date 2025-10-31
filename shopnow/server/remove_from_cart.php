<?php
require 'db.php';
if (!session_id()) session_start();
header('Content-Type: application/json');

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if (!$id) {
    echo json_encode(['error' => 'Invalid id']);
    exit;
}
$stmt = $conn->prepare('DELETE FROM cart WHERE id = ?');
$stmt->bind_param('i', $id);
$ok = $stmt->execute();
echo json_encode(['success' => $ok]);
?>
