<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (empty($_SESSION["logged_in"]) || ($_SESSION["user_type"] ?? "") !== "customer") {
    header("Location: /clothingstore/view/Login/login.php");
    exit;
}
$customerName = htmlspecialchars((string)($_SESSION["user_name"] ?? "Customer"), ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Your Choice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="/clothingstore/view/shared.css">
</head>
<body class="home-page" id="top" data-customer="<?php echo htmlspecialchars((string)($_SESSION["user_name"] ?? "Customer"), ENT_QUOTES, "UTF-8"); ?>">
    <header class="site-header"><h1>YOUR CHOICE</h1><p class="tagline">Your Style, Your Fashion!</p></header>
    <hr>
    <table class="navigation" width="100%">
        <tr>
            <td><a href="clothingstore.php">Home</a></td>
            <td><a href="my_account.php">My Account</a></td>
            <td><a href="my_orders.php">My Orders</a></td>
            <td><a href="wishlist.php">Wishlist <span class="wishlist-count">0</span></a></td>
            <td><a href="../Login/logout.php">Logout</a></td>
            <td><a href="cart.php">Cart <span class="cart-count">0</span></a></td>
        </tr>
    </table>
    <main class="main-content">
        <section class="home-card">
            <h2>My Orders</h2>
            <p class="section-text"><?php echo $customerName; ?>, here are your orders. You can cancel an order while it is <strong>Pending</strong>.</p>
            <p class="demo-note" style="text-align:center;color:#5c6b7d;font-size:13px;">Orders are saved to the database. Browser storage keeps a copy for this demo view.</p>
            <div id="ordersList"></div>
        </section>
    </main>
    <footer class="site-footer"><h3>Contact Information</h3><p>Email: your_choice@gmail.com</p><p>Phone: 01311317311</p><hr><p>Copyright &copy; 2026 YOUR CHOICE</p></footer>
    <a href="#top" class="fixed-contact">&uarr; Back to Top</a>
    <div id="cartToast" class="cart-toast"></div>
    <script src="cart.js"></script>
</body>
</html>



