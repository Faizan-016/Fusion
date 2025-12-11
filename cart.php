<?php
$conn = new mysqli("localhost", "root", "", "fusion_database");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// FETCH CART DATA
$query = "
    SELECT 
        cart.id AS cart_id,
        cart.quantity,
        products.product_name,
        products.price,
        products.image
    FROM cart
    JOIN products ON cart.product_id = products.id
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo "Fusion - Cart"; ?></title>
    <link rel="icon" type="images/png" href="images/fusion-round.png">

    <link rel="stylesheet" href="styles/color.css" />
    <link rel="stylesheet" href="styles/style.css" />
    <link rel="stylesheet" href="styles/products_screen.css" />
    <link rel="stylesheet" href="styles/cart.css" />
    <link rel="stylesheet" href="styles/product_details.css">
    <link rel="stylesheet" href="components/button.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />
</head>

<body class="featured-wrapper">

    <!-- ⭐⭐ ORIGINAL HEADER (unchanged) ⭐⭐ -->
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

    <!-- CART SECTION -->
    <div class="cart-container">

        <h1 class="cart-title">Shopping Cart</h1>

        <table class="cart-table">

            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>

                <?php 
                $total = 0;

                while($row = $result->fetch_assoc()):
                    $subtotal = $row['price'] * $row['quantity'];
                    $total += $subtotal;
                ?>

                <tr>
                    <td class="product-info">
                        <img src="<?php echo $row['image']; ?>" alt="">
                        <div>
                            <h3><?php echo $row['product_name']; ?></h3>
                            <p>Price: $<?php echo $row['price']; ?></p>
                            <a href="remove_item_cart.php?id=<?php echo $row['cart_id']; ?>" class="remove">Remove</a>
                        </div>
                    </td>

                    <td>
                        <input type="number" value="<?php echo $row['quantity']; ?>" class="qty-box" disabled>
                    </td>

                    <td class="subtotal">$<?php echo number_format($subtotal, 2); ?></td>
                </tr>

                <?php endwhile; ?>
            </tbody>

        </table>

        <!-- TOTAL BOX -->
        <div class="totals-box">
            <div class="line total"><span>Total</span><span>$<?php echo number_format($total, 2); ?></span></div>
        </div>

    </div>

    <!-- ⭐⭐ ORIGINAL FOOTER (unchanged) ⭐⭐ -->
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

</body>
</html>
