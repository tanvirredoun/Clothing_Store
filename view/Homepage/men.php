<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Men's Collection - Your Choice</title>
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

            <h2>Men's Collection</h2>
            <p class="section-text">Shirt, pant and t-shirt for everyday style.</p>

            <div class="product-grid">
                <article class="product-card" data-category="Shirt">
                    <img src="../../Image/shirt.jpg" alt="Shirt">
                    <h3>Shirt</h3>
                    <p>Choose your favourite Shirt type.</p>
                    <p class="price">From BDT 1,500</p>
                    <button type="button" class="view-types-btn">View Types</button>

                    <div class="types-panel">
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Formal Shirt</span>
                                <span class="type-price">BDT 1,500</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Formal Shirt" data-price="1500">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Casual Shirt</span>
                                <span class="type-price">BDT 1,200</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Casual Shirt" data-price="1200">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Denim Shirt</span>
                                <span class="type-price">BDT 1,600</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Denim Shirt" data-price="1600">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Printed Shirt</span>
                                <span class="type-price">BDT 1,300</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Printed Shirt" data-price="1300">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Linen Shirt</span>
                                <span class="type-price">BDT 1,700</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Linen Shirt" data-price="1700">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="product-card" data-category="Pant">
                    <img src="../../Image/pant.jpg" alt="Pant">
                    <h3>Pant</h3>
                    <p>Choose your favourite Pant type.</p>
                    <p class="price">From BDT 1,800</p>
                    <button type="button" class="view-types-btn">View Types</button>

                    <div class="types-panel">
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Jeans Pant</span>
                                <span class="type-price">BDT 1,800</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Jeans Pant" data-price="1800">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Chino Pant</span>
                                <span class="type-price">BDT 1,600</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Chino Pant" data-price="1600">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Formal Pant</span>
                                <span class="type-price">BDT 1,700</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Formal Pant" data-price="1700">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Cargo Pant</span>
                                <span class="type-price">BDT 1,900</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Cargo Pant" data-price="1900">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Cotton Pant</span>
                                <span class="type-price">BDT 1,500</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Cotton Pant" data-price="1500">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="product-card" data-category="T-shirt">
                    <img src="../../Image/tshirt.jpg" alt="T-shirt">
                    <h3>T-shirt</h3>
                    <p>Choose your favourite T-shirt type.</p>
                    <p class="price">From BDT 700</p>
                    <button type="button" class="view-types-btn">View Types</button>

                    <div class="types-panel">
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Basic T-shirt</span>
                                <span class="type-price">BDT 700</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Basic T-shirt" data-price="700">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Polo T-shirt</span>
                                <span class="type-price">BDT 950</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Polo T-shirt" data-price="950">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Graphic T-shirt</span>
                                <span class="type-price">BDT 900</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Graphic T-shirt" data-price="900">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Oversized T-shirt</span>
                                <span class="type-price">BDT 1,000</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Oversized T-shirt" data-price="1000">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Sports T-shirt</span>
                                <span class="type-price">BDT 850</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Men Sports T-shirt" data-price="850">Add to Cart</button>
                            </div>
                        </div>
                    </div>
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

    <script src="cart.js"></script>

</body>

</html>






