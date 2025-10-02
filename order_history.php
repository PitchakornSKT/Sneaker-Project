<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start();

// ตรวจสอบว่ามี user_id ใน session หรือไม่
if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in to view order history.";
    exit;
}

// 1. สร้าง connection กับฐานข้อมูล
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sneakerstore";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. ใช้ user_id จาก session
$user_id = $_SESSION['user_id'];

// 3. เขียนคำสั่ง SQL ในการดึงข้อมูลจากตาราง orders, order_items และ products
$sql = "SELECT orders.id as order_id, products.product_name as product_name,  order_items.quantity as quantity, order_items.total_price as total_price
        FROM orders
        JOIN order_items ON orders.id = order_items.order_id
        JOIN products ON order_items.product_id = products.product_id
        JOIN user ON orders.user_id = user.user_id
        WHERE orders.user_id = $user_id";

$result = $conn->query($sql);

function get_total_items_in_cart() {
    if (isset($_SESSION['cart'])) {
        return array_sum($_SESSION['cart']);
    } else {
        return 0;
    }
}


$conn->close();
?> 


<!DOCTYPE html>
<html lang="en">
<head>
   




    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />
    <script src="https://kit.fontawesome.com/6f0943671f.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


</head>
<body>

<div class="navbar">
            <div class="logo">
                <a href="index.php">
                    <span>Sneaker Store</span>
                </a>
            </div>
            <ul>
                <li><a href="index.php#header">Home</a></li>
                <li><a href="index.php#new_product">What's New</a></li>
                <li><a href="index.php#brand">Brands</a></li>
                <li><a href="index.php#product">Products</a></li>
    
            </ul>
            <div class="icons">
                <li><a href="cart.php?user_id=<?php echo $user_id ?>"><i class="fas fa-shopping-cart"></i></a></li>
                <li>
                    <a href=""><i class="fas fa-user"></i></a>
                    <ul class="sub-menu">
                        <li>
                            <a href="profile.php?user_id=<?php echo $user_id; ?>">Edit Profile</a>
                        </li>
                        <li>
                            <a href="order_history.php?user_id<?php echo $user_id; ?>">History</a>
                        </li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </li>
            </div>
        </div>




<div class="container" style="padding: 60px;  font-family: 'IBM Plex Sans Thai', sans-serif;">

<div class="goback" style="display: flex; justify-content: space-between;">
    <h1 class="my-4">Order History</h1>  
</div>
<?php while ($row = $result->fetch_assoc()): ?>
    <div class="">
        <div class="card-body" style="display: flex; justify-content: space-between;">
           
            <p class="card-text">รหัสออเดอร์ : <?= $row["order_id"] ?></p>
            <p class="card-text">ชื่อสินค้า: <?= $row["product_name"] ?></p>
    
            <p class="card-text">จำนวน: <?= $row["quantity"] ?> ชิ้น</p>
            <p class="card-text">รวมราคาทั้งสิ้น: <?= $row["total_price"] ?> บาท</p>
        </div>
    </div>
<?php endwhile; ?>
</div>
    <!-- Add Bootstrap 5 JS -->

    <?php include 'footer.php'; ?>

