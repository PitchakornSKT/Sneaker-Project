<?php 
    require 'config.php'; 
    ini_set('display_errors', 0);
    $user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sneaker Store</title>
    <link rel="stylesheet" href="style_detail.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
    <script src="https://kit.fontawesome.com/6f0943671f.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    
</head>
<body>
    <div class="header" id="header">
        <div class="navbar">
            <div class="logo">
                <a href="index.php">
                    <span>Sneaker Store</span>
                </a>
            </div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#new_product">What's New</a></li>
                <li><a href="index.php#brand">Bands</a></li>
                <li><a href="index.php#product">Products</a></li>
            </ul>
            <div class="icons">
                <li><a href="cart.php?user_id=<?php echo $user_id ?>"><i class="fas fa-shopping-cart"></i></a></li>
                <li><a href=""><i class="fas fa-user"></i>
                    <ul class="sub-menu">
                        <li>
                            <a href="profile.php?user_id=<?php echo $user_id; ?>">Edit Profile</a>
                        </li>
                        <li>
                            <a href="order_history.php?user_id<?php echo $user_id; ?>">History</a>
                        </li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </a></li>
            </div>
        </div>
    </div>


    <div class="product-detail-container" id="product-detail">
        <?php 
        $user_id = $_GET['user_id'];
        $product_id = $_REQUEST['product_id'];
        $sql = "SELECT * FROM products WHERE product_id=$product_id";
        $result = mysqli_query($conn, $sql);
        
        while($data = mysqli_fetch_array($result))
        {
            ?>
            <div class="product-content">
                <div class="column-left">
                        <?php 
                        echo '<img src="data:image/jpeg;base64,'.base64_encode($data['product_image']).'"/>';
                        ?>
                    </div>
                    <div class="column-right">
                        <div class="product-name">
                            <?php echo $data['product_name']; ?>
                        </div>
                        <div class="product-price">
                            ฿<?php echo $data['product_price']; ?>
                        </div>
                        <div class="btn">
                            <div class="b-1"><a href="#">Buy Now!</a></div>
                            <div class="b-2"><?php echo "<a href='cart.php?user_id=$user_id&product_id=$product_id'><i class='uil uil-shopping-cart'></i> Add to Cart</a>"; ?></div>
                        </div>
                        <div class="title-detail">
                            รายละเอียดสินค้า
                        </div>
                        <div class="product-detail">
                            <?php echo $data['product_description']; ?>
                        </div>
                        <div class="product-color">
                            <?php echo "Color : ".$data['product_color']; ?>
                        </div>
                        <div class="product-model">
                            <?php echo "Model : ".$data['product_model']; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
    
</body>
</html>