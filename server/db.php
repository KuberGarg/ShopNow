<?php
$host = "localhost";
$user = "root";  // default user for XAMPP
$pass = "";      // default password is empty
$dbname = "shopnow_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed"]));
}
?>
