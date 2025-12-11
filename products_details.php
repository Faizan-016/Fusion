<?php
// -------------------- DATABASE CONNECT --------------------
$conn = new mysqli("localhost", "root", "", "fusion_database");

if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

// -------------------- GET PRODUCT ID --------------------
$id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// -------------------- FETCH MAIN PRODUCT --------------------
$sql = "SELECT * FROM products_details WHERE id = $id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    die("Product Not Found!");
}

$product = $result->fetch_assoc();

// -------------------- FETCH RELATED PRODUCTS --------------------
$related_sql = "SELECT * FROM products_details WHERE id != $id LIMIT 4";
$related_products = $conn->query($related_sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $product['name']; ?> - Details</title>

    <link rel="icon" type="images/png" href="images/fusion-round.png">

    <link rel="stylesheet" href="styles/color.css" />
    <link rel="stylesheet" href="styles/style.css" />
    <link rel="stylesheet" href="styles/products_screen.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="components/button.css">
    <link rel="stylesheet" href="styles/product_details.css">
</head>

<body class="featured-wrapper">

    <!-- -------------------- HEADER (UNCHANGED) -------------------- -->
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

    <!-- -------------------- PRODUCT DETAILS -------------------- -->
    <div class="product-row">

        <!-- LEFT IMAGES -->
        <div class="product-col image-col">
            <img src="<?php echo $product['main_image']; ?>" id="mainImage" />
            

            <div class="thumb-row">
                <?php if ($product['thumb1']) { ?>
                    <img class="thumb" src="<?php echo $product['thumb1']; ?>">
                <?php } ?>
                <?php if ($product['thumb2']) { ?>
                    <img class="thumb" src="<?php echo $product['thumb2']; ?>">
                <?php } ?>
                <?php if ($product['thumb3']) { ?>
                    <img class="thumb" src="<?php echo $product['thumb3']; ?>">
                <?php } ?>
            </div>
        </div>

        <!-- MIDDLE INFO -->
        <div class="product-col details-col">

            <p class="brand"><?php echo $product['brand']; ?></p>
            <h1 class="product-title"><?php echo $product['name']; ?></h1>

            <h2 class="price">$<?php echo $product['price']; ?></h2>

            <div class="rating">
                <?php echo str_repeat("★", $product['rating']); ?>
            </div>

            <div class="product-description-section">
                <h3>Description</h3>
                <p><?php echo $product['description']; ?></p>
            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="product-col qty-col">
            <label class="label">Quantity:</label>

            <div class="qty-box">
                <button class="qty-btn" id="minus">-</button>
                <input type="number" id="qty" value="1" min="1">
                <button class="qty-btn" id="plus">+</button>
            </div>

            <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <input type="hidden" id="qtyInputForm" name="quantity" value="1">

            <button class="btn" type="submit">Add to Bucket</button>
        </form>



        </div>
    </div>


    <!-- -------------------- RELATED PRODUCTS -------------------- -->
    <div class="small-container">
        <div class="row row-2">
            <h2>Related Products</h2>
        </div>
    </div>

    <section class="products-page">
        <div class="products-grid">

            <?php while ($row = $related_products->fetch_assoc()) { ?>
                <div class="product-card">
                    <a href="products_details.php?id=<?php echo $row['id']; ?>">
                        <div class="img-box">
                            <img src="<?php echo $row['main_image']; ?>" />
                        </div>
                        <h3><?php echo $row['name']; ?></h3>
                        <div class="price">$<?php echo $row['price']; ?></div>
                    </a>
                </div>
            <?php } ?>

        </div>
    </section>

    <!-- -------------------- FOOTER -------------------- -->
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


    <script>
        let ProductImg = document.getElementById("mainImage");
        let SmallImg = document.getElementsByClassName("thumb");

        for (let i = 0; i < SmallImg.length; i++) {
            SmallImg[i].onclick = function() {
                ProductImg.src = SmallImg[i].src;
            };
        }

        let qtyInput = document.getElementById("qty");
        document.getElementById("plus").onclick = () => qtyInput.value++;
        document.getElementById("minus").onclick = () => {
            if (qtyInput.value > 1) qtyInput.value--;
        };
    let qtyInput = document.getElementById("qty");
    let qtyFormInput = document.getElementById("qtyInputForm");

    qtyInput.onchange = () => qtyFormInput.value = qtyInput.value;

    document.getElementById("plus").onclick = () => {
        qtyInput.value++;
        qtyFormInput.value = qtyInput.value;
    };

    document.getElementById("minus").onclick = () => {
        if (qtyInput.value > 1) qtyInput.value--;
        qtyFormInput.value = qtyInput.value;
    };
</script>

</body>
</html>
