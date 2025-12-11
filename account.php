<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo "Account"; ?></title>
    <link rel="icon" type="images/png" href="images/fusion-round.png">

    <link rel="stylesheet" href="styles/color.css" />
    <link rel="stylesheet" href="styles/style.css" />
    <link rel="stylesheet" href="styles/products_screen.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="components/button.css">
    <link rel="stylesheet" href="styles/product_details.css">
    <link rel="stylesheet" href="styles/cart.css">
    <link rel="stylesheet" href="styles/account.css">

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
                        <li><a href="components/">Contact Us</a></li>
                        <li><a href="account.php">Account</a></li>
                    </ul>
                </nav>
                <a href="cart.php"><img src="images/bag.png" width="25px" height="25px"></a>
                <img src="images/menu.png" class="menu-icon" onclick="menutoggle()" />
            </div>
        </div>
    </div>

  <div class="account-page">
    <div class="row">

        <!-- LEFT SIDE IMAGE -->
        <div class="col-2">
            <img src="images/forlogin.png" width="100%">
        </div>

        <!-- RIGHT SIDE FORM -->
        <div class="col-2">
            <div class="form-container">

    <div class="form-btn">
        <span onclick="loginTab()">Login</span>
        <span onclick="registerTab()">Register</span>
        <div id="indicator"></div>
    </div>

    <!-- LOGIN FORM -->
    <form id="LoginForm" action="login.php" method="post">
        <input type="text" placeholder="Username" name="email">
        <input type="password" placeholder="Password" name="pass">
        <button type="submit">Login</button>
        <a href="#">Forgot Password?</a>
    </form>

    <!-- REGISTER FORM -->
    <form id="RegForm" action="register.php" method="post">
        <input type="text" placeholder="Username" name="name">
        <input type="email" placeholder="Email" name="email">
        <input type="password" placeholder="Password" name="pass">
        <button type="submit">Register</button>
    </form>

</div>

        </div>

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
    
var LoginForm = document.getElementById("LoginForm");
var RegForm = document.getElementById("RegForm");
var indicator = document.getElementById("indicator");

var tabs = document.querySelectorAll(".form-btn span");

function moveIndicator(tab) {
    indicator.style.width = tab.offsetWidth + "px";
    indicator.style.left = tab.offsetLeft + "px";
}

function loginTab() {
    LoginForm.style.left = "0px";
    RegForm.style.left = "350px";
    moveIndicator(tabs[0]);   // move under Login
}

function registerTab() {
    LoginForm.style.left = "-350px";
    RegForm.style.left = "0px";
    moveIndicator(tabs[1]);   // move under Register
}

// Set default underline position on page load
moveIndicator(tabs[0]);

 src="script.js"




</script>


</body>

</html>