<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_GET['product_id'];
    
    if (isset($_FILES["product_image"]) && $_FILES["product_image"]["error"] == 0){
        $image = $_FILES["product_image"]["tmp_name"];
        $imageContent = file_get_contents($image);
      
        // Prepare SQL statement
        $stmt = $conn->prepare("UPDATE products SET product_image = ? WHERE product_id = ?");
        
        // Bind parameters
        $stmt->bind_param("si", $imageContent, $product_id);
        
        // Execute statement
        $stmt->execute();
        
        if ($stmt) {
            $_SESSION["success"] = "Image uploaded";
            header("Location: admin.php");
            exit(); // ต้องการจบการทำงานหลังจาก redirect
        } else {
            $_SESSION["error"] = "Upload failed";
        }
    } else {
        $_SESSION["error"] = "Select File";
    }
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
<h1>Upload</h1>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <?php if(isset($_SESSION["success"])) { ?>
            <div class="alert alert-success">
              <?php 
                echo $_SESSION["success"];
                unset($_SESSION["success"]);
              ?>
            </div>
          <?php } ?>
          <input type="file" class="form-control" name="product_image">
          <button type="submit" class="btn btn-success">upload</button>
        </div>
    </form>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
