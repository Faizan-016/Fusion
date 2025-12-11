<?php
$conn = new mysqli("localhost", "root", "", "fusion_database");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_id = intval($_POST['product_id']);

    // Check if item already exists in cart
    $check = $conn->query("SELECT * FROM cart WHERE product_id = $product_id");

    if ($check->num_rows > 0) {
        // If exists, just increase quantity
        $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE product_id = $product_id");
    } else {
        // Insert new row
        $conn->query("INSERT INTO cart (product_id, quantity) VALUES ($product_id, 1)");
    }

    header("Location: cart.php");
    exit;
}

?>
