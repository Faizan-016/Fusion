<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "fusion_database";   // <-- your database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM hero_section LIMIT 1";
$result = $conn->query($sql);

$hero = $result->fetch_assoc();


// Fetch featured products
$sql = "SELECT * FROM featured_products LIMIT 6";
$result = $conn->query($sql);

$products = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
// Fetch Latest Products
$sql_latest = "SELECT * FROM latest_products LIMIT 6";
$result_latest = $conn->query($sql_latest);

$latest_products = [];
if ($result_latest->num_rows > 0) {
    while ($row = $result_latest->fetch_assoc()) {
        $latest_products[] = $row;
    }
}



?>

 <!-- LANDING-PAGE UI -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fusion</title>
    <link rel="icon" type="images/png" href="images/fusion-round.png">

    <link rel="stylesheet" href="styles/color.css">
    <link rel="stylesheet" href="styles/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="components/button.css">
</head>

<body>

    <div class="header">
        <div class="animated-bg" aria-hidden="true">
            <div class="blob"></div>
            <div class="blob blob2"></div>
        </div>

        <div class="container">

            <!-- NAVBAR -->
            <div class="navbar">
                <div class="logo">
                    <img src="images/logo.png" alt="Logo" height="110">
                </div>

                <nav>
                    <ul id="MenuItems">
                        <li><a href="fusion.php">Home</a></li>
                        <li><a href="products.php">Products</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="account.php">Account</a></li>
                    </ul>
                </nav>

                <a href="cart.php"><img src="images/bag.png" width="25px" height="25px"></a>
                <img src="images/menu.png" class="menu-icon" onclick="menutoggle()">
            </div>

            <!-- HERO SECTION (Dynamic) -->
            <div class="row">
                <div class="col-2">
                    <h1><?php echo $hero['main_title']; ?></h1>

                    <p><?php echo $hero['subtitle']; ?></p>

                    <a href="" class="btn">
                        <?php echo $hero['hero_btn']; ?> &#10230;
                    </a>
                </div>

                <div class="col-2">
                    <div class="image-hover-box">
                        <img src="images/<?php echo $hero['hero_img_default']; ?>" class="img-default float-img">
                        <img src="images/<?php echo $hero['hero_img_hover']; ?>" class="img-hover float-img">
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- FEATURED CATEGORIES -->
    <div class="categories">
        <div class="small-container">
            <h2 class="section-title">Featured Categories</h2>

            <div class="cat-row">

                <div class="cat-col">
                    <div class="cat-box">
                        <a href="products.php"><img src="images/electronics.png" alt="Electronics"></a>
                    </div>
                    <a href="products.php">
                        <h3>Electronics</h3>
                    </a>
                </div>

                <div class="cat-col">
                    <div class="cat-box">
                        <a href="products.php"><img src="images/fashion.png" alt="Fashion"></a>
                    </div>
                    <a href="products.php">
                        <h3>Fashion</h3>
                    </a>
                </div>

                <div class="cat-col">
                    <div class="cat-box">
                        <a href="products.php"><img src="images/home-essentials.png" alt="Home Essentials"></a>
                    </div>
                    <a href="products.php">
                        <h3>Home Essentials</h3>
                    </a>
                </div>

                <div class="cat-col">
                    <div class="cat-box">
                        <a href="products.php"><img src="images/accessories.png" alt="Accessories"></a>
                    </div>
                    <a href="products.php">
                        <h3>Accessories</h3>
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- FEATURED PRODUCTS -->
            <section class="product-grid">
                <h2 class="title">Featured Products</h2>

                <div class="grid-center">
                <div class="grid-6">
            <?php foreach ($products as $p): ?>
                <div class="product-card">
                    <img src="images/<?php echo $p['image']; ?>" alt="<?php echo $p['product_name']; ?>">
                    <h3><?php echo $p['product_name']; ?></h3>
                    <p class="price">$<?php echo $p['price']; ?></p>
                    <div class="rating">
                        <?php echo str_repeat("★", $p['rating']); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

                </div>
            </section>

    <!-- LATEST PRODUCTS -->
    <section class="product-grid">
    <h2 class="title">Latest Products</h2>

    <div class="grid-center">
        <div class="grid-6">

            <?php foreach ($latest_products as $lp): ?>

                <div class="product-card">

                    <?php
                        // If URL image → use directly
                        // If filename → use images/ folder
                        $img = (strpos($lp['image'], 'http') === 0)
                                ? $lp['image']
                                : 'images/' . $lp['image'];
                    ?>

                    <img src="<?php echo $img; ?>" alt="<?php echo $lp['product_name']; ?>">

                    <h3><?php echo $lp['product_name']; ?></h3>

                    <p class="price">$<?php echo $lp['price']; ?></p>

                    <div class="rating">
                        <?php echo str_repeat("★", $lp['rating']); ?>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>

    <!-- OFFER SECTION -->
    <div class="offer">
        <div class="small-container">
            <div class="rows">
                <div class="col-4">
                    <img src="images/exclusive.png" class="offer-img">
                </div>
                <div class="col-4">
                    <p>Exclusive Available on Fusion.</p>
                    <h1>SmartWatch Series</h1>
                    <small>
                        The future of connectivity is here with our latest SmartWatch Series.
                        Stay connected, track your fitness, and manage your day with ease.
                    </small>
                    <a href="" class="btn">Buy Now →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- TESTIMONIALS -->
    <div class="testimonials">
        <h2>What Our Customers Say</h2>

        <div class="testimonial-container">

            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p>"Fusion has completely changed the way I shop online.
                    The product quality is excellent, delivery is fast, and
                    the checkout process is incredibly smooth."</p>
                <h4>- Sarah Mitchell</h4>
            </div>

            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p>"The variety of products is impressive. Every order arrived as described.
                    Customer support is very responsive."</p>
                <h4>- Daniel Roberts</h4>
            </div>

            <div class="testimonial-card">
                <div class="stars">★★★★☆</div>
                <p>"My shopping experience with Fusion has always been reliable.
                    Interface is easy to use. Fair prices."</p>
                <h4>- Ayesha Khan</h4>
            </div>

        </div>
    </div>

    <!-- BRAND SLIDER -->
    <div class="brand-slider">
        <div class="brand-track">
            <div class="brand-item"><img src="images/oppo.png"></div>
            <div class="brand-item"><img src="images/coca-cola.png"></div>
            <div class="brand-item"><img src="images/colgate.png"></div>
            <div class="brand-item"><img src="images/nike.png"></div>
            <div class="brand-item"><img src="images/polo.png"></div>
            <div class="brand-item"><img src="images/paypal.png"></div>

            <!-- Duplicate loop -->
            <div class="brand-item"><img src="images/oppo.png"></div>
            <div class="brand-item"><img src="images/coca-cola.png"></div>
            <div class="brand-item"><img src="images/colgate.png"></div>
            <div class="brand-item"><img src="images/nike.png"></div>
            <div class="brand-item"><img src="images/polo.png"></div>
            <div class="brand-item"><img src="images/paypal.png"></div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <div class="container">
            <div class="row">

                <div class="footer-col-1">
                    <h3>Download Our App</h3>
                    <p>Download App for Android and iOS mobile phone.</p>
                    <div class="app-logo">
                        <img src="images/playstore.png">
                        <img src="images/appstore.png">
                    </div>
                </div>

                <div class="footer-col-2">
                    <img src="images/logo.png" alt="">
                    <p>Our Purpose is to sustainably make the pleasure of shopping accessible to all.</p>
                </div>

                <div class="footer-col-3">
                    <h3>Useful Links</h3>
                    <ul>
                        <li>Coupons</li>
                        <li>Blog Post</li>
                        <li>Return Policy</li>
                        <li>Join Affiliate</li>
                    </ul>
                </div>

                <div class="footer-col-4">
                    <h3>Follow Us</h3>
                    <ul>
                        <li>Facebook</li>
                        <li>Twitter</li>
                        <li>Instagram</li>
                        <li>YouTube</li>
                    </ul>
                </div>

            </div>

            <hr>
            <p class="copyright">Copyright 2024 – Fusion</p>
        </div>
    </div>

    <script>
        var MenuItems = document.getElementById("MenuItems");
        MenuItems.style.maxHeight = "0px";

        function menutoggle() {
            if (MenuItems.style.maxHeight == "0px") {
                MenuItems.style.maxHeight = "200px";
            } else {
                MenuItems.style.maxHeight = "0px";
            }
        }
    </script>

</body>

</html>
