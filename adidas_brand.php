<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sneaker Store</title>
    <link rel="stylesheet" href="style_nike.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
    <script src="https://kit.fontawesome.com/6f0943671f.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
                <li><a href=""><i class="fas fa-shopping-cart"></i></a></li>
                <li><a href=""><i class="fas fa-user"></i>
                    <ul class="sub-menu">
                        <li><a href="">Edit Profile</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </a></li>
            </div>
        </div>
    </div>
    <div class="title-header-section" id="product">แบรนด์ <span>Adidas</span></div>
    <div class="product-container">
        <?php
        $sql = "SELECT * FROM products WHERE product_brand = 'Adidas'";
        $result = mysqli_query($conn,$sql);
        $check_faculty = mysqli_num_rows($result) > 0;
        
        if($check_faculty){
            while($data = mysqli_fetch_array($result))
            {
                $product_id = $data['product_id'];
                ?>
                <div class="product-content">
                    <div class="product-item">
                        <?php echo "<a href='detail.php?product_id=$product_id'>"; ?>
                            <div class="product_img">
                                <?php 
                                echo '<img src="data:image/jpeg;base64,'.base64_encode($data['product_image']).'"/>';
                                ?>
                        </div>
                        </a>
                        <div class="product-name">
                            <?php echo $data['product_name']; ?>
                        </div>
                        <div class="product-price">
                        <?php echo "฿".$data['product_price']; ?>
                        </div>
                        <div class="button-cart">
                            <a href="">Add Cart</a>
                        </div>
                    </div>
                </div>
                <?php 
            }
        }else
        {
            echo "Not Found";
        }  
        ?>
    </div>


    
    <script src="script.js"></script>
</body>
</html>