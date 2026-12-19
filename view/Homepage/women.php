<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women's Collection - Your Choice</title>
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

            <h2>Women's Collection</h2>
            <p class="section-text">Kurti, sharee, skirt and top for every occasion.</p>

            <div class="product-grid">
                <article class="product-card" data-category="Kurti">
                    <img src="../../Image/kurti.jpg" alt="Kurti">
                    <h3>Kurti</h3>
                    <p>Choose your favourite Kurti type.</p>
                    <p class="price">From BDT 1,200</p>
                    <button type="button" class="view-types-btn">View Types</button>

                    <div class="types-panel">
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Cotton Kurti</span>
                                <span class="type-price">BDT 1,200</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Cotton Kurti" data-price="1200">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Embroidered Kurti</span>
                                <span class="type-price">BDT 1,600</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Embroidered Kurti" data-price="1600">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Printed Kurti</span>
                                <span class="type-price">BDT 1,350</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Printed Kurti" data-price="1350">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Long Kurti</span>
                                <span class="type-price">BDT 1,500</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Long Kurti" data-price="1500">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Party Kurti</span>
                                <span class="type-price">BDT 1,800</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Party Kurti" data-price="1800">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="product-card" data-category="Sharee">
                    <img src="../../Image/share.jpg" alt="Sharee">
                    <h3>Sharee</h3>
                    <p>Choose your favourite Sharee type.</p>
                    <p class="price">From BDT 2,200</p>
                    <button type="button" class="view-types-btn">View Types</button>

                    <div class="types-panel">
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Cotton Sharee</span>
                                <span class="type-price">BDT 2,200</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Cotton Sharee" data-price="2200">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Silk Sharee</span>
                                <span class="type-price">BDT 3,500</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Silk Sharee" data-price="3500">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Jamdani Sharee</span>
                                <span class="type-price">BDT 4,200</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Jamdani Sharee" data-price="4200">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Katan Sharee</span>
                                <span class="type-price">BDT 3,900</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Katan Sharee" data-price="3900">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Printed Sharee</span>
                                <span class="type-price">BDT 2,500</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Printed Sharee" data-price="2500">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="product-card" data-category="Skirt">
                    <img src="../../Image/skirt.jpg" alt="Skirt">
                    <h3>Skirt</h3>
                    <p>Choose your favourite Skirt type.</p>
                    <p class="price">From BDT 1,400</p>
                    <button type="button" class="view-types-btn">View Types</button>

                    <div class="types-panel">
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Long Skirt</span>
                                <span class="type-price">BDT 1,400</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Long Skirt" data-price="1400">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Denim Skirt</span>
                                <span class="type-price">BDT 1,300</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Denim Skirt" data-price="1300">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Pleated Skirt</span>
                                <span class="type-price">BDT 1,500</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Pleated Skirt" data-price="1500">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">A-line Skirt</span>
                                <span class="type-price">BDT 1,450</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women A-line Skirt" data-price="1450">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Printed Skirt</span>
                                <span class="type-price">BDT 1,250</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Printed Skirt" data-price="1250">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </article>
                <article class="product-card" data-category="Top">
                    <img src="../../Image/top.jpg" alt="Top">
                    <h3>Top</h3>
                    <p>Choose your favourite Top type.</p>
                    <p class="price">From BDT 850</p>
                    <button type="button" class="view-types-btn">View Types</button>

                    <div class="types-panel">
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Casual Top</span>
                                <span class="type-price">BDT 850</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Casual Top" data-price="850">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Formal Top</span>
                                <span class="type-price">BDT 1,100</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Formal Top" data-price="1100">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Crop Top</span>
                                <span class="type-price">BDT 900</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Crop Top" data-price="900">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Floral Top</span>
                                <span class="type-price">BDT 950</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Floral Top" data-price="950">Add to Cart</button>
                            </div>
                        </div>
                        <div class="type-option">
                            <div class="type-info">
                                <span class="type-name">Sleeveless Top</span>
                                <span class="type-price">BDT 800</span>
                            </div>
                            <div class="type-actions">
                                <div class="qty-picker">
                                    <button type="button" class="qty-minus" aria-label="Decrease quantity">&minus;</button>
                                    <span class="qty-value">1</span>
                                    <button type="button" class="qty-plus" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="button" class="add-to-cart" data-name="Women Sleeveless Top" data-price="800">Add to Cart</button>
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






