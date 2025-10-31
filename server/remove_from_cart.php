<?php
require 'db.php';
session_start();

$id = $_POST['id']; // cart item ID

$sql = "DELETE FROM cart WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'Failed to delete']);
}
?>
