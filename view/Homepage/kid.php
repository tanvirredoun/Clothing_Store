<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kid's Collection - Your Choice</title>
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

            <h2>Kid's Collection</h2>
            <p class="section-text">T-shirt, top and pant for active little ones.</p>

            <div class="product-grid">
                <article class="product-card" data-category="T-shirt">
                    <img src="../../Image/tshirtkid.jpg" alt="T-shirt">
                    <h3>T-shirt</h3>
                    <p>Choose your favourite T-shirt type.</p>
                    <p class="price">From BDT 700</p>
                    <button type="button" class="view-types-btn">View Types</button>

                    <div class="types-panel">
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Cartoon T-shirt</span>
                                <span class="type-price">BDT 700</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Cartoon T-shirt" data-price="700">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Striped T-shirt</span>
                                <span class="type-price">BDT 650</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Striped T-shirt" data-price="650">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Polo T-shirt</span>
                                <span class="type-price">BDT 800</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Polo T-shirt" data-price="800">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Printed T-shirt</span>
                                <span class="type-price">BDT 750</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Printed T-shirt" data-price="750">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Sports T-shirt</span>
                                <span class="type-price">BDT 780</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Sports T-shirt" data-price="780">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="product-card" data-category="Top">
                    <img src="../../Image/topkid.jpg" alt="Top">
                    <h3>Top</h3>
                    <p>Choose your favourite Top type.</p>
                    <p class="price">From BDT 650</p>
                    <button type="button" class="view-types-btn">View Types</button>

                    <div class="types-panel">
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Floral Top</span>
                                <span class="type-price">BDT 650</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Floral Top" data-price="650">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Casual Top</span>
                                <span class="type-price">BDT 600</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Casual Top" data-price="600">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Party Top</span>
                                <span class="type-price">BDT 900</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Party Top" data-price="900">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Cotton Top</span>
                                <span class="type-price">BDT 620</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Cotton Top" data-price="620">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Ruffle Top</span>
                                <span class="type-price">BDT 850</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Ruffle Top" data-price="850">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="product-card" data-category="Pant">
                    <img src="../../Image/pantkid.jpg" alt="Pant">
                    <h3>Pant</h3>
                    <p>Choose your favourite Pant type.</p>
                    <p class="price">From BDT 900</p>
                    <button type="button" class="view-types-btn">View Types</button>

                    <div class="types-panel">
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Denim Pant</span>
                                <span class="type-price">BDT 900</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Denim Pant" data-price="900">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Jogger Pant</span>
                                <span class="type-price">BDT 850</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Jogger Pant" data-price="850">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Cotton Pant</span>
                                <span class="type-price">BDT 800</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Cotton Pant" data-price="800">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Short Pant</span>
                                <span class="type-price">BDT 700</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Short Pant" data-price="700">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Cargo Pant</span>
                                <span class="type-price">BDT 950</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Kids Cargo Pant" data-price="950">Add to Cart</button>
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






