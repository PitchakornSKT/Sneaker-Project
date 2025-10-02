<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST["product_name"];
    $product_description = $_POST["product_description"];
    $product_brand = $_POST["product_brand"];
    $product_model = $_POST["product_model"];
    $product_color = $_POST["product_color"];
    $product_price = $_POST["product_price"];

    // Inserting data into the database
    $sql = "INSERT INTO products (product_name, product_description, product_brand, product_model, product_color, product_price) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssssd", $product_name, $product_description, $product_brand, $product_model, $product_color, $product_price);
        if ($stmt->execute()) {
            header("Location: admin.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Error: " . $conn->error;
    }
}

if (isset($_FILES["product_image"]) && $_FILES["product_image"]["error"] == 0){
  $image = $_FILES["product_image"]["tmp_name"];
  $imageContent = file_get_contents($image);

  $stmt = $conn->prepare("INSERT INTO products(product_image) VALUES(?)");
  $stmt->execute([$imageContent]);

  if ($stmt){
    $_SESSION["success"] = "image uploaded";
    header("Location: admin.php");
  }else{
    $_SESSION["error"] = "upload fail";
    
  }
}else{
  $_SESSION["error"] = "Select File";
  
}
?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://poseidon-code.github.io/supacons/dist/supacons.all.css" >

    <title>Product Management System</title>
</head>
<body>
<div class="container mt-5">
    <h1>Add Product</h1>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="product_name" class="form-label">Name</label>
            <input type="text" class="form-control" id="product_name" name="product_name" required>
        </div>
        <div class="mb-3">
            <label for="product_description" class="form-label">Description</label>
            <textarea class="form-control" id="product_description" name="product_description"></textarea>
        </div>
        <div class="mb-3">
            <label for="product_brand">Brand</label>
            <select class="form-control" id="product_brand" name="product_brand">
                <option value="Nike">Nike</option>
                <option value="Adidas">Adidas</option>
                <option value="New Balance">New Balance</option>
                <option value="Puma">Puma</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="product_model">Model</label>
            <select class="form-control" id="product_model" name="product_model">
                <option value="Air">Air</option>
                <option value="Air Jordan">Air Jordan</option>
                <option value="Zoom">Zoom</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="product_color">Color</label>
            <select class="form-control" id="product_color" name="product_color">
                <option value="White">White</option>
                <option value="Black">Black</option>
                <option value="Red">Red</option>
                <option value="Blue">Blue</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="product_price" class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" id="product_price" name="product_price" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
