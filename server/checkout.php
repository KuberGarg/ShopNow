<?php
require 'db.php';

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];
$session_id = session_id();
if(!session_id()) session_start();

$sql = "INSERT INTO cart (product_id, quantity, session_id) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $product_id, $quantity, $session_id);
if($stmt->execute()){
    echo json_encode(['success'=>true]);
}else{
    echo json_encode(['error'=>'Failed to add']);
}
?>