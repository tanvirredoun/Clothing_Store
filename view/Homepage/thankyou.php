<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$customerName = trim((string) ($_SESSION["user_name"] ?? ""));
if ($customerName === "") {
    $customerName = "Customer";
}
$customerName = htmlspecialchars($customerName, ENT_QUOTES, "UTF-8");
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - Your Choice</title>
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
            <?php if (!empty($_SESSION["logged_in"])): ?>
                <td><a href="../Login/logout.php">Logout</a></td>
            <?php else: ?>
                <?php if (!empty($_SESSION["logged_in"]) && ($_SESSION["user_type"] ?? "") === "customer"): ?>
            <td><a href="my_account.php">My Account</a></td>
            <td><a href="my_orders.php">My Orders</a></td>
            <td><a href="../Login/logout.php">Logout</a></td>
            <?php else: ?>
            <td><a href="../Login/login.php">Login</a></td>
            <?php endif; ?>
            <?php endif; ?>
            <td><a href="cart.php">Cart <span class="cart-count">0</span></a></td>
        </tr>
    </table>

    <main class="main-content">
        <section class="home-card thankyou-card">
            <p class="thankyou-icon">&#127881;</p>
            <h2>Thank You, <?php echo $customerName; ?>!</h2>
            <p class="section-text">Thank you for shopping with us.</p>
            <p class="section-text">Your order has been received and is being prepared with care.</p>

            <div id="orderSummary" class="order-summary"></div>

            <div class="thankyou-note">
                <p><strong>What happens next?</strong></p>
                <p>We will confirm your order by phone/email.</p>
                <p>Delivery usually takes 2-5 working days.</p>
                <p>For help, contact us at <strong>your_choice@gmail.com</strong>.</p>
            </div>

            <div class="cart-actions">
                <a href="clothingstore.php" class="btn primary">Continue Shopping</a>
                <a href="women.php" class="btn light">Shop Women</a>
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




