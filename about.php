<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title><?php echo "About"; ?></title>
    <link rel="icon" type="images/png" href="images/fusion-round.png">

    <link rel="stylesheet" href="styles/color.css" />
    <link rel="stylesheet" href="styles/style.css" />
    <link rel="stylesheet" href="styles/products_screen.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="components/button.css">
    <link rel="stylesheet" href="styles/product_details.css">
    <link rel="stylesheet" href="styles/cart.css">
    <link rel="stylesheet" href="styles/about.css">

</head>

<body class="featured-wrapper">
    <!-- HEADER -->
    <div class="header">
        <div class="container">
            <div class="navbar">
                <div class="logo">
                    <img src="images/logo.png" alt="Logo" height="110" />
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
                <img src="images/bag.png" width="25" height="25" />
                <img src="images/menu.png" class="menu-icon" onclick="menutoggle()" />
            </div>
        </div>
    </div>


    <!-- ABOUT HERO SECTION -->
    <section class="about-hero">
        <div class="about-hero-content">
            <h1>About Fusion Store</h1>
            <p>Your trusted destination for premium quality products at the best prices.</p>
        </div>
    </section>

    
    <!-- ABOUT MAIN SECTION -->
    <section class="about-section">
        <div class="about-container">

            <div class="about-image">
                <img src="images/banner.png" alt="About Us">
            </div>

            <div class="about-text">
                <h2>Who We Are</h2>
                <p>
                    At Fusion Store, we believe in delivering premium, stylish, and affordable
                    products that enhance your everyday life. Our mission is to ensure quality
                    and satisfaction with every purchase.
                </p>

                <p>
                    We partner with trusted brands and verified sellers to bring you reliable
                    products—from fashion to electronics and lifestyle accessories.
                </p>
            </div>

        </div>
    </section>

    <!-- MISSION + VISION SECTION -->
    <section class="mission-vision">
        <div class="mv-box">
            <h3>Our Mission</h3>
            <p>
                To provide premium quality products at affordable prices while ensuring a smooth
                and enjoyable shopping experience.
            </p>
        </div>

        <div class="mv-box">
            <h3>Our Vision</h3>
            <p>
                To become the most trusted online store by offering value, quality,
                and exceptional customer service.
            </p>
        </div>
    </section>



    <!-- FOOTER -->
    <div class="footer">
        <div class="container">
            <div class="row">

                <div class="footer-col-1">
                    <h3>Download Our App</h3>
                    <p>Download App for Android and iOS mobile phone.</p>
                    <div class="app-logo">
                        <img src="images/playstore.png" />
                        <img src="images/appstore.png" />
                    </div>
                </div>

                <div class="footer-col-2">
                    <img src="images/logo.png" />
                    <p style="color:white;">Our Purpose is to sustainably make the pleasure and benefits of sports
                        accessible to the many.</p>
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

            <hr />
            <p class="copyright">Copyright 2024 – Fusion</p>
        </div>
    </div>


</body>

</html>