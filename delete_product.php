<?php
require 'config.php';

$product_id = $_GET['product_id'];

$sql = "DELETE FROM products WHERE product_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id); // Corrected to use $product_id

if ($stmt->execute()) {
  header("Location: admin.php");
  exit();
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}
?>
