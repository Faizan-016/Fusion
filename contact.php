<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$database = "fusion_database";

// Establish connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("<div style='padding:15px; background:#ffcccc; margin:20px; border-radius:5px;'>
            <strong>Error!</strong> Database connection failed: " . mysqli_connect_error() . "
         </div>");
} else {
    echo "<!-- Database connected successfully (debugging note) -->"; // Optional: Remove after testing
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve and sanitize inputs
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $desc = mysqli_real_escape_string($conn, trim($_POST['desc']));

    // Basic server-side validation
    $errors = [];
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($desc)) $errors[] = "Message is required.";

    if (empty($errors)) {
        // Insert query
        $sql = "INSERT INTO contactus (name, email, concern, dt) 
                VALUES ('$name', '$email', '$desc', CURRENT_TIMESTAMP())";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<div style='padding:15px; background:#90ee90; margin:20px; border-radius:5px;'>
                    <strong>Success!</strong> Your message was submitted.
                  </div>";
        } else {
            echo "<div style='padding:15px; background:#ffcccc; margin:20px; border-radius:5px;'>
                    <strong>Error!</strong> Failed to insert data: " . mysqli_error($conn) . "
                  </div>";
        }
    } else {
        // Display validation errors
        echo "<div style='padding:15px; background:#ffcccc; margin:20px; border-radius:5px;'>
                <strong>Validation Errors:</strong><br>" . implode("<br>", $errors) . "
              </div>";
    }
}

// Close connection
mysqli_close($conn);
?>

<!-- CONTACT_PAGE UI -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo "Fusion - Contact"; ?></title>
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
    <link rel="stylesheet" href="styles/contact.css">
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


    <section class="contact-hero">
        <h1>Contact Us</h1>
        <p>Have questions? We're here to help you anytime.</p>
    </section>

    <section class="contact-section">
        <div class="contact-container">

            <!-- LEFT: CONTACT INFO -->
            <div class="contact-info">
                <h2>Get in Touch</h2>
                <p>Feel free to reach out to us for product inquiries, order issues, or general support.</p>

                <div class="info-box">
                    <h3>Email</h3>
                    <p>support@fusionstore.com</p>
                </div>

                <div class="info-box">
                    <h3>Phone</h3>
                    <p>+92 300 1234567</p>
                </div>

                <div class="info-box">
                    <h3>Address</h3>
                    <p>Fusion Store, Plaza #5, Lahore, Pakistan</p>
                </div>
            </div>

            <!-- RIGHT: CONTACT FORM -->
            <div class="contact-form">
                <h2>Send Us a Message</h2>

                <form method="post" action="">  <!-- Added method="post" and action="" for proper submission -->
                    <div class="input-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your full name" required>  <!-- Added name and id -->
                    </div>

                    <div class="input-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>  <!-- Added name and id -->
                    </div>

                    <div class="input-group">
                        <label for="desc">Your Message</label>
                        <textarea id="desc" name="desc" placeholder="Write your message..." required></textarea>  <!-- Added name and id -->
                    </div>

                    <button type="submit" class="contact-btn">Send Message</button>
                </form>
            </div>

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
