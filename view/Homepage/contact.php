<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Your Choice</title>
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
            <h2>Contact Us</h2>
            <p class="section-text">Have a question about an order or a product? We are happy to help.</p>

            <div class="product-grid about-grid">
                <article class="product-card">
                    <h3>Email</h3>
                    <p><a href="mailto:your_choice@gmail.com">your_choice@gmail.com</a></p>
                </article>
                <article class="product-card">
                    <h3>Phone</h3>
                    <p><a href="tel:+8801311317311">01311317311</a></p>
                </article>
                <article class="product-card">
                    <h3>Address</h3>
                    <p>House 12, Road 5, Dhanmondi, Dhaka 1205, Bangladesh</p>
                </article>
            </div>

            <div class="home-section">
                <h2>Send Us a Message</h2>
                <form action="#" method="post" class="contact-form">
                    <table class="form-table profile-table">
                        <tr>
                            <td><label for="cname">Your Name:</label></td>
                            <td><input type="text" id="cname" name="cname" placeholder="Enter your name" required></td>
                        </tr>
                        <tr>
                            <td><label for="cemail">Email:</label></td>
                            <td><input type="email" id="cemail" name="cemail" placeholder="Enter your email" required></td>
                        </tr>
                        <tr>
                            <td><label for="cmessage">Message:</label></td>
                            <td><textarea id="cmessage" name="cmessage" rows="5" placeholder="Write your message" required></textarea></td>
                        </tr>
                        <tr>
                            <td colspan="2" class="button-cell">
                                <button type="reset" class="cancel-btn">Clear</button>
                                <button type="submit" class="register-btn">Send Message</button>
                            </td>
                        </tr>
                    </table>
                </form>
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
