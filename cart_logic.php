<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fusion_database");

if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

$product_id = intval($_POST['product_id']);
$qty = intval($_POST['quantity']);

// CHECK IF PRODUCT ALREADY EXISTS IN CART
$check = $conn->query("SELECT * FROM cart WHERE product_id = $product_id");

if ($check->num_rows > 0) {
    // UPDATE QTY
    $conn->query("UPDATE cart SET quantity = quantity + $qty WHERE product_id = $product_id");
} else {
    // INSERT NEW ROW
    $conn->query("INSERT INTO cart (product_id, quantity) VALUES ($product_id, $qty)");
}

header("Location: cart.php");
exit;
?>
