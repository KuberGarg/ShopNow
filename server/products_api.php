<?php
require 'db.php';

$sql = "SELECT id, name, category, price, description, image FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

header('Content-Type: application/json');
echo json_encode($products);
$conn->close();
?>
