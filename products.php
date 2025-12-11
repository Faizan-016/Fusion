<?php
// DATABASE CONNECTION
$host = "localhost";
$user = "root";
$pass = "";
$db   = "fusion_database";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

// FETCH ALL PRODUCTS
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo "Fusion - Products"; ?></title>
    <link rel="icon" type="images/png" href="images/fusion-round.png">

    <link rel="stylesheet" href="styles/color.css" />
    <link rel="stylesheet" href="styles/style.css" />
    <link rel="stylesheet" href="styles/products_screen.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="components/button.css">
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
                        <li><a class="active" href="products.php">Products</a></li>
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

    <!-- PRODUCTS SECTION -->
    <section class="products-page">

        <div class="products-header">
            <h2 class="title">All Products</h2>

            <select class="sort-box">
                <option>Default Sorting</option>
                <option>Sort by Price</option>
                <option>Sort by Rating</option>
            </select>
        </div>

        <div class="products-grid">

            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    

                    <div class="product-card">
                        <a href="products_details.php?id=<?php echo $row['id']; ?>">
                            
                            <div class="img-box">
                                <img src="proxy.php?url=<?php echo urlencode($row['image']); ?>">

                            </div>

                            <h3><?php echo $row['product_name']; ?></h3>

                            <p class="price">$<?php echo number_format($row['price'], 2); ?></p>

                            <div class="rating">
                                <?php echo str_repeat("★", $row['rating']); ?>
                                <?php echo str_repeat("☆", 5 - $row['rating']); ?>
                            </div>

                        </a>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <p>No products found.</p>
            <?php endif; ?>

        </div>

        <!-- PAGINATION -->
        <div class="page-btn">
            <span>1</span>
            <span>2</span>
            <span>3</span>
            <span>4</span>
            <span>5</span>
            <span>&#8594;</span>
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
                    <p style="color:white;">Our Purpose is to sustainably make the pleasure and benefits of sports accessible to the many.</p>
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

    <script>
        var MenuItems = document.getElementById("MenuItems");

        MenuItems.style.maxHeight = "0px";
        function menutoggle() {
            if (MenuItems.style.maxHeight === "0px") {
                MenuItems.style.maxHeight = "200px";
            } else {
                MenuItems.style.maxHeight = "0px";
            }
        }
    </script>

</body>
</html>
