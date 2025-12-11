<?php
$conn = new mysqli("localhost", "root", "", "fusion_database");

$id = intval($_GET['id']);

$conn->query("DELETE FROM cart WHERE id = $id");    

header("Location: cart.php");
exit;
?>
