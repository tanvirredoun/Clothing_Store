<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$loggedIn = !empty($_SESSION["logged_in"]);
$userName = $loggedIn ? (string) $_SESSION["user_name"] : "";
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YOUR CHOICE - Online Clothing Store</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="/clothingstore/view/shared.css">
</head>

<body id="top" class="home-page">

    <header class="site-header">
        <h1>YOUR CHOICE</h1>
        <p class="tagline">Your Style, Your Fashion!</p>
    </header>

    <hr>

    <table class="navigation" width="100%">
        <tr>
            <td><a href="about.php">About Us</a></td>
            <td><a href="contact.php">Contact Us</a></td>
            <?php if ($loggedIn): ?>
                <td><a href="../Login/logout.php">Logout</a></td>
            <?php else: ?>
                <td><a href="../Login/login.php">Login</a></td>
            <?php endif; ?>
            <td><a href="cart.php">Cart <span class="cart-count">0</span></a></td>
        </tr>
    </table>

    <main class="main-content">

        <section class="home-card">

            <div class="home-hero">
                <h2>Fashion for Every You</h2>
                <p>Fresh styles, comfortable fits and prices you will love.</p>
                <div class="hero-actions">
                    <a href="women.php" class="btn primary">Shop Women</a>
                    <a href="men.php" class="btn light">Shop Men</a>
                    <a href="kid.php" class="btn light">Shop Kids</a>
                </div>
                <?php if ($loggedIn): ?>
                    <p class="section-text welcome-text">
                        Welcome back, <?php echo htmlspecialchars($userName, ENT_QUOTES, "UTF-8"); ?>!
                    </p>
                <?php endif; ?>
            </div>

            <div class="home-section">
                <h2>Welcome to Our Clothing Store</h2>
                <p class="section-text">
                    Discover fashionable clothing at affordable prices.
                </p>
                <p class="section-text">
                    Find your favorite outfits for every occasion!
                </p>
            </div>

            <div class="offer-box">
                <h2>Special Offer</h2>
                <p>Get up to <strong>20% discount</strong> on selected products!</p>
                <p>Shop your favorite fashion today!</p>
            </div>

            <div class="quick-links">
                <?php if ($loggedIn): ?>
                    <h2>Start Shopping</h2>
                    <p>You are signed in. Explore your favourite collection.</p>
                    <a href="women.php" class="btn primary">Shop Now</a>
                <?php else: ?>
                    <h2>Start With Your Choice</h2>
                    <p>Already registered? Sign in to continue.</p>
                    <a href="../Login/login.php" class="btn light">Login</a>
                    <a href="../Customer/c_registration.php" class="btn light">
                        Create Customer Account
                    </a>
                <?php endif; ?>
            </div>

        </section>

    </main>

    <footer class="site-footer">

        <h3>Contact Information</h3>
        <p>Email: your_choice@gmail.com</p>
        <p>Phone: 01311317311</p>

        <hr>

        <p>
            <a href="about.php">About Us</a> |
            <a href="contact.php">Contact Us</a>
        </p>

        <p>Copyright &copy; 2026 YOUR CHOICE</p>

    </footer>

    <a href="#top" class="fixed-contact">&uarr; Back to Top</a>

    <p class="controller-links">
        PHP Controllers:
        <a href="../../Control/admin_control.php">Admin</a> |
        <a href="../../Control/customer_control.php">Customer</a> |
        <a href="../../Control/manager_control.php">Manager</a> |
        <a href="../../Control/deliverystaff_control.php">Delivery Staff</a> |
        <a href="../../Control/login_control.php">Login</a>
    </p>

    <script src="cart.js"></script>
</body>

</html>
