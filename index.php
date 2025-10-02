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
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />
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
                <li><a href="#header">Home</a></li>
                <li><a href="#new_product">What's New</a></li>
                <li><a href="#brand">Brands</a></li>
                <li><a href="#product">Products</a></li>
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
        <div class="header-btn">
            <a href="#product">Shop Now! &rarr;</a>
        </div>
    </div>

    <div class="title-header-section" id="new_product">ผลิตภัณฑ์ล่าสุดของเรา <span>มาดูว่ามีอะไรใหม่บ้างได้เลย</span></div>
    <section>
        <div class="swiper mySwiper container" id="swiper">
            <div class="swiper-wrapper content">
                <div class="swiper-slide card">
                    <div class="card-content">
                        <div class="product-ad">
                            <span class="product-name-ad">Nike Air Max 90 LV8</span>
                            <span class="product-moto-ad">ซิลลูเอทโปรดของคุณขึ้นไปอีกขั้น</span>
                            <span class="product-price-ad">฿5,400</span>
                        </div>
                        <div class="image">
                            <img src="img/products/nike-air-max-90-lv8_ad.png" alt="">
                        </div>
                    </div>
                </div>

                <div class="swiper-slide card">
                    <div class="card-content">
                        <div class="product-ad">
                            <span class="product-name-ad">Nike Air Force 1 '07 Essential</span>
                            <span class="product-moto-ad">รองเท้าบาสด้วย Swoosh แบบปักไซส์มินิ</span>
                            <span class="product-price-ad">฿4,300</span>
                        </div>
                        <div class="image">
                            <img src="img/products/nike-airforce1-07-essential-ad.png" alt="">
                        </div>
                    </div>
                </div>

                <div class="swiper-slide card">
                    <div class="card-content">
                        <div class="product-ad">
                            <span class="product-name-ad">Nike Air Dunk Jumbo</span>
                            <span class="product-moto-ad">ลุคโปรดของคุณมาในแบบใหญ่และโดดเด่น</span>
                            <span class="product-price-ad">฿4,900</span>
                        </div>
                        <div class="image">
                            <img src="img/products/nike-air-dunk-jumbo-ad.png" alt="">
                        </div>
                    </div>
                </div>

                <div class="swiper-slide card">
                    <div class="card-content">
                        <div class="product-ad">
                            <span class="product-name-ad">Nike Zoom Vomero 5</span>
                            <span class="product-moto-ad">คู่โปรดที่มีความซับซ้อน มีมิติ และแต่งสไตล์ได้ง่าย</span>
                            <span class="product-price-ad">฿6,000</span>
                        </div>
                        <div class="image">
                            <img src="img/products/nike-zoom-vomero-5-ad.png" alt="">
                        </div>
                    </div>
                </div>

                <div class="swiper-slide card">
                    <div class="card-content">
                        <div class="product-ad">
                            <span class="product-name-ad">Nike Air More Uptempo</span>
                            <span class="product-moto-ad">กลับมาอีกครั้งในรูปแบบของรองเท้าแตะ</span>
                            <span class="product-price-ad">฿3,400</span>
                        </div>
                        <div class="image">
                            <img src="img/products/nike-air-more-uptempo-ad.png" alt="">
                        </div>
                    </div>
                </div>

                <div class="swiper-slide card">
                    <div class="card-content">
                        <div class="product-ad">
                            <span class="product-name-ad">Nike Air Pegasus '89 G NRG</span>
                            <span class="product-moto-ad">โลโก้ Swoosh แบบย่นและวัสดุยืดหยุ่นมันวาว</span>
                            <span class="product-price-ad">฿5,400</span>
                        </div>
                        <div class="image">
                            <img src="img/products/air-pegasus-89-g-nrg-ad.png" alt="">
                        </div>
                    </div>
                </div>

                <!-- <div class="swiper-slide button">
                    <div class="button-more">
                        <a href="">เลือกชมสินค้าอื่นๆได้ที่นี่</a>
                    </div>
                </div> -->



            </div>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <!-- <div class="swiper-pagination"></div> -->
    </section>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

    <!-- Initialize Swiper -->
    <script>
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 4,
            centeredSlides: true,
            spaceBetween: 25,
            pagination: {
                el: ".swiper-pagination",
                type: "fraction",
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });

        var appendNumber = 4;
        var prependNumber = 1;
        document
            .querySelector(".prepend-2-slides")
            .addEventListener("click", function(e) {
                e.preventDefault();
                swiper.prependSlide([
                    '<div class="swiper-slide">Slide ' + --prependNumber + "</div>",
                    '<div class="swiper-slide">Slide ' + --prependNumber + "</div>",
                ]);
            });
        document
            .querySelector(".prepend-slide")
            .addEventListener("click", function(e) {
                e.preventDefault();
                swiper.prependSlide(
                    '<div class="swiper-slide">Slide ' + --prependNumber + "</div>"
                );
            });
        document
            .querySelector(".append-slide")
            .addEventListener("click", function(e) {
                e.preventDefault();
                swiper.appendSlide(
                    '<div class="swiper-slide">Slide ' + ++appendNumber + "</div>"
                );
            });
        document
            .querySelector(".append-2-slides")
            .addEventListener("click", function(e) {
                e.preventDefault();
                swiper.appendSlide([
                    '<div class="swiper-slide">Slide ' + ++appendNumber + "</div>",
                    '<div class="swiper-slide">Slide ' + ++appendNumber + "</div>",
                ]);
            });
    </script>


    <div class="title-header-section" id="brand">หมวดหมู่สินค้า <span>ที่คุณอาจเปลี่ยนใจ</span></div>
    <div class="brand-container">
        <div class="brand-content">
            <div class="nike-brand">
                <a href="nike_brand.php">
                    <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <title>Nike</title>
                        <path d="M24 7.8L6.442 15.276c-1.456.616-2.679.925-3.668.925-1.12 0-1.933-.392-2.437-1.177-.317-.504-.41-1.143-.28-1.918.13-.775.476-1.6 1.036-2.478.467-.71 1.232-1.643 2.297-2.8a6.122 6.122 0 00-.784 1.848c-.28 1.195-.028 2.072.756 2.632.373.261.886.392 1.54.392.522 0 1.11-.084 1.764-.252L24 7.8z" />
                    </svg>
                </a>
            </div>
            <div class="adidas-brand">
                <a href="adidas_brand.php">
                    <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <title>Adidas</title>
                        <path d="M11.936 17.952c0-.644.517-1.16 1.162-1.16.644 0 1.16.516 1.16 1.16a1.157 1.157 0 01-1.16 1.161 1.157 1.157 0 01-1.162-1.16m4.724 0c0-.645.517-1.162 1.161-1.162s1.161.517 1.161 1.161-.517 1.161-1.16 1.161a1.157 1.157 0 01-1.162-1.16m-10.95 0c0-.645.517-1.162 1.161-1.162s1.16.517 1.16 1.161-.516 1.161-1.16 1.161a1.157 1.157 0 01-1.161-1.16m-4.724 0c0-.645.517-1.162 1.161-1.162s1.161.517 1.161 1.161a1.157 1.157 0 01-1.161 1.161 1.157 1.157 0 01-1.16-1.16m9.55-2.052h-1.01v4.063h1.01v-4.063zM3.3 19.964h1.01v-4.063H3.3v.326a2.087 2.087 0 00-1.2-.374c-1.162 0-2.1.938-2.1 2.1 0 1.168.938 2.099 2.1 2.099.445 0 .858-.135 1.2-.374v.286zm15.674 0h1.01v-4.063h-1.01v.326a2.087 2.087 0 00-1.2-.374c-1.162 0-2.1.938-2.1 2.1a2.092 2.092 0 002.1 2.099c.445 0 .858-.135 1.2-.374v.286zm1.384-1.32c.032.82.732 1.4 1.9 1.4.955 0 1.742-.414 1.742-1.328 0-.636-.358-1.01-1.185-1.17l-.644-.126c-.414-.08-.7-.16-.7-.406 0-.27.278-.39.628-.39.51 0 .716.255.732.557h1.018c-.056-.795-.692-1.328-1.718-1.328-1.057 0-1.686.58-1.686 1.336 0 .922.748 1.073 1.392 1.193l.533.095c.382.072.549.183.549.406 0 .199-.191.397-.645.397-.66 0-.874-.342-.882-.636h-1.034zM8.024 14.517v1.71a2.087 2.087 0 00-1.2-.374c-1.162 0-2.1.938-2.1 2.1 0 1.168.938 2.099 2.1 2.099.444 0 .858-.135 1.2-.374v.286h1.01v-5.447h-1.01zm6.226 0v1.71a2.087 2.087 0 00-1.2-.374c-1.161 0-2.1.938-2.1 2.1a2.092 2.092 0 002.1 2.099c.445 0 .858-.135 1.2-.374v.286h1.01v-5.447h-1.01zm-11.626-1.2l.684 1.2h4.716l-1.869-3.229-3.53 2.028zm7.913 2.21v-1.01h3.713l-3.96-6.855L6.751 9.69l2.776 4.827v1.01h1.01zm5.217-1.01h4.723L14.37 3.948l-3.531 2.036 4.915 8.533z" />
                    </svg>
                </a>
            </div>
            <div class="newbalance-brand">
                <a href="newbalance_brand.php">
                    <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <title>New Balance</title>
                        <path d="M12.169 10.306l1.111-1.937 3.774-.242.132-.236-3.488-.242.82-1.414h6.47c1.99 0 3.46.715 2.887 2.8-.17.638-.979 2.233-3.356 2.899.507.06 1.76.616 1.54 2.057-.384 2.558-3.69 3.774-5.533 3.774l-7.641.006-.38-1.48 4.005-.28.137-.237-4.346-.264-.467-1.755 6.178-.363.137-.231-11.096-.693.534-.925 11.948-.775.138-.231-3.504-.231m5 .385l1.1-.006c.738-.005 1.502-.34 1.783-1.018.259-.632-.088-1.171-.55-1.166h-1.067l-1.266 2.19zm-1.27 2.195l-1.326 2.305h1.265c.589 0 1.64-.292 1.964-1.128.302-.781-.253-1.177-.638-1.177h-1.266zM6.26 16.445l-.77 1.315L0 17.77l.534-.923 5.726-.402zm.385-10.216l4.417.006.336 1.248-5.276-.33.523-.924zm5 2.245l.484 1.832-7.542-.495.528-.92 6.53-.417zm-3.84 5.281l-.957 1.661-5.32-.302.534-.924 5.743-.435z" />
                    </svg>
                </a>
            </div>
            <div class="puma-brand">
                <a href="puma_brand.php">
                    <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <title>Puma</title>
                        <path d="M23.845 3.008c-.417-.533-1.146-.106-1.467.08-2.284 1.346-2.621 3.716-3.417 5.077-.626 1.09-1.652 1.89-2.58 1.952-.686.049-1.43-.084-2.168-.405-1.807-.781-2.78-1.792-3.017-1.97-.487-.37-4.23-4.015-7.28-4.164 0 0-.372-.75-.465-.763-.222-.025-.45.451-.616.501-.15.053-.413-.512-.565-.487-.153.02-.302.586-.6.877-.22.213-.486.2-.637.463-.052.096-.034.265-.093.42-.127.32-.551.354-.555.697 0 .381.357.454.669.72.248.212.265.362.554.461.258.088.632-.187.964-.088.277.081.543.14.602.423.054.256 0 .658-.34.613-.112-.015-.598-.174-1.198-.11-.725.077-1.553.309-1.634 1.11-.041.447.514.97 1.055.866.371-.071.196-.506.399-.716.267-.27 1.772.944 3.172.944.593 0 1.031-.15 1.467-.605.04-.029.093-.102.155-.11a.632.632 0 01.195.088c1.131.897 1.984 2.7 6.13 2.721.582.007 1.25.279 1.796.777.48.433.764 1.125 1.037 1.825.418 1.053 1.161 2.069 2.292 3.203.06.068.99.78 1.06.833.012.01.084.167.053.255-.02.69-.123 2.67 1.365 2.753.366.02.275-.231.275-.41-.005-.341-.065-.685.113-1.04.253-.478-.526-.709-.509-1.756.019-.784-.645-.651-.984-1.25-.19-.343-.368-.532-.35-.946.073-2.38-.517-3.948-.805-4.327-.227-.294-.423-.403-.207-.54 1.24-.815 1.525-1.574 1.525-1.574.66-1.541 1.256-2.945 2.075-3.57.166-.12.589-.44.852-.56.763-.362 1.173-.578 1.388-.788.356-.337.635-1.053.294-1.48z" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <div class="title-header-section" id="product">เลือกชมสินค้าของเรา <span>และหาสไตล์ที่เหมาะกับคุณ</span></div>
    <div class="product-container">
        <?php
        $sql = "SELECT * FROM products";
        $result = mysqli_query($conn, $sql);
        $check_faculty = mysqli_num_rows($result) > 0;

        if ($check_faculty) {
            while ($data = mysqli_fetch_array($result)) {
                $product_id = $data['product_id'];
        ?>
                <div class="product-content">
                    <div class="product-item">
                        <?php echo "<a href='detail.php?user_id=$user_id&product_id=$product_id'>"; ?>
                        <div class="product_img">
                            <?php
                            echo '<img src="data:image/jpeg;base64,' . base64_encode($data['product_image']) . '"/>';
                            ?>
                        </div>
                        </a>
                        <div class="product-name">
                            <?php echo $data['product_name']; ?>
                        </div>
                        <div class="product-price">
                            <?php echo "฿" . $data['product_price']; ?>
                        </div>
                        <div style="
                            color: #fff;
                            font-size: 20px;
                            padding: 0.8rem 150px;
                            background-color: #000;
                            border-bottom-left-radius: 20px;
                            border-bottom-right-radius: 20px;
                            transition: .3s ease;
                        ">
                            Add Cart
                        </div>
                        <?php echo "</a>"; ?>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "Not Found";
        }
        ?>
    </div>



    <script src="script.js"></script>
</body>

</html>