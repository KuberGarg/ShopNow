<?php
header('Content-Type: application/json');
require 'db.php';

$sql = "SELECT id, name, category, price, description, image FROM products";
$result = $conn->query($sql);
$products = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()){
        $products[] = $row;
    }
    echo json_encode($products);
} else {
    echo json_encode(['error' => 'No products found']);
}
$conn->close();
?>
