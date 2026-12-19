<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Your Choice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="/clothingstore/view/shared.css">
</head>
<body class="home-page" id="top" data-customer="<?php echo htmlspecialchars((string)($_SESSION["user_name"] ?? "Customer"), ENT_QUOTES, "UTF-8"); ?>">

    <header class="site-header">
        <h1>YOUR CHOICE</h1>
        <p class="tagline">Your Style, Your Fashion!</p>
    </header>

    <hr>

    <table class="navigation" width="100%">
        <tr>
            <td><a href="clothingstore.php">Home</a></td>
            <td><a href="about.php">About Us</a></td>
            <td><a href="contact.php">Contact Us</a></td>
            <?php if (!empty($_SESSION["logged_in"]) && ($_SESSION["user_type"] ?? "") === "customer"): ?>
            <td><a href="my_account.php">My Account</a></td>
            <td><a href="my_orders.php">My Orders</a></td>
            <td><a href="../Login/logout.php">Logout</a></td>
            <?php else: ?>
            <td><a href="../Login/login.php">Login</a></td>
            <?php endif; ?>
            <td><a href="cart.php">Cart <span class="cart-count">0</span></a></td>
        </tr>
    </table>

    <main class="main-content">
        <section class="home-card">
            <h2>About Us</h2>
            <p class="section-text">
                <strong>Your Choice</strong> is an online clothing store that brings fashionable and affordable
                outfits to your doorstep. We started with a simple idea: everyone deserves to look good without
                spending too much.
            </p>
            <p class="section-text">
                We offer collections for women, men and kids, carefully selected for comfort, quality and style.
                Our team works with trusted suppliers so every order meets the standard our customers expect.
            </p>

            <div class="home-section">
                <h2>Why Shop With Us?</h2>
                <div class="product-grid about-grid">
                    <article class="product-card">
                        <h3>Quality</h3>
                        <p>Fabric and stitching are checked before every order is shipped.</p>
                    </article>
                    <article class="product-card">
                        <h3>Affordable Prices</h3>
                        <p>Special offers and discounts on selected products for every budget.</p>
                    </article>
                    <article class="product-card">
                        <h3>Fast Delivery</h3>
                        <p>Reliable delivery across the country with friendly customer support.</p>
                    </article>
                </div>
            </div>

            <div class="cart-actions">
                <a href="clothingstore.php" class="btn light">Back to Home</a>
                <a href="women.php" class="btn primary">Shop Now</a>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <h3>Contact Information</h3>
        <p>Email: your_choice@gmail.com</p>
        <p>Phone: 01311317311</p>
        <hr>
        <p>Copyright &copy; 2026 YOUR CHOICE</p>
    </footer>

    <a href="#top" class="fixed-contact">&uarr; Back to Top</a>
    <div id="cartToast" class="cart-toast"></div>
    <script src="cart.js"></script>
</body>
</html>
