<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kid's Collection - Your Choice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="/clothingstore/view/shared.css">
</head>

<body class="home-page" id="top">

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
            <td><a href="../Login/login.php">Login</a></td>
                    <td><a href="cart.php">Cart <span class="cart-count">0</span></a></td>
        </tr>
    </table>

    <main class="main-content">

        <section class="home-card">

            <h2>Kid's Collection</h2>
            <p class="section-text">T-shirt, top and pant for active little ones.</p>

            <div class="product-grid">

                <article class="product-card">
                    <img src="../../Image/kid.jpg" alt="Kids T-shirt">
                    <h3>T-shirt</h3>
                    <p>Soft and playful t-shirt for daily wear.</p>
                    <p class="price">BDT 700</p>
                    <div class="qty-picker">
                        <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                        <span class="qty-value">1</span>
                        <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                    </div>
                    <button type="button" class="add-to-cart"
                            data-name="Kids T-shirt" data-price="700">
                        Add to Cart
                    </button>
                </article>

                <article class="product-card">
                    <img src="../../Image/kid.jpg" alt="Kids Top">
                    <h3>Top</h3>
                    <p>Comfortable top for school and play.</p>
                    <p class="price">BDT 650</p>
                    <div class="qty-picker">
                        <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                        <span class="qty-value">1</span>
                        <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                    </div>
                    <button type="button" class="add-to-cart"
                            data-name="Kids Top" data-price="650">
                        Add to Cart
                    </button>
                </article>

                <article class="product-card">
                    <img src="../../Image/kid.jpg" alt="Kids Pant">
                    <h3>Pant</h3>
                    <p>Easy-to-wear pant for all-day comfort.</p>
                    <p class="price">BDT 900</p>
                    <div class="qty-picker">
                        <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                        <span class="qty-value">1</span>
                        <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                    </div>
                    <button type="button" class="add-to-cart"
                            data-name="Kids Pant" data-price="900">
                        Add to Cart
                    </button>
                </article>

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

    <div class="cart-status">&#128722; Cart: <span class="cart-count">0</span></div>
    <div id="cartToast" class="cart-toast"></div>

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
