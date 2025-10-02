<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_GET['product_id'];
    $product_name = $_POST["product_name"];
    $product_description = $_POST["product_description"];
    $product_price = $_POST["product_price"];

    $sql = "UPDATE products SET product_name=?, product_description=?, product_price=? WHERE product_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $product_name, $product_description, $product_price, $product_id);

    if ($stmt->execute()) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Get product details
$product_id = $_GET['product_id'];
$sql = "SELECT * FROM products WHERE product_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
?>
<?php include 'header.php'; ?>
<div class="container mt-5">
    <h1>Edit Product</h1>
    <form method="post">
        <input type="hidden" name="product_id" value="<?= $product_id; ?>">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="product_name" value="<?= $product['product_name']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="product_description"><?= $product['product_description']; ?></textarea>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" id="price" name="product_price" value="<?= $product['product_price']; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>
<?php include 'footer.php'; ?>
