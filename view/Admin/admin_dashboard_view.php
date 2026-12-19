<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (empty($_SESSION["logged_in"]) || ($_SESSION["user_type"] ?? "") !== "admin") {
    header("Location: /clothingstore/view/Login/login.php");
    exit;
}

$errors = $errors ?? [];
$success = $success ?? "";
$action = $action ?? "";
$adminProducts = $adminProducts ?? [];
$adminOrders = $adminOrders ?? [];
$adminUsers = $adminUsers ?? [];

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function old_post($key, $default = "")
{
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST[$key]) && !is_array($_POST[$key])) {
        return (string) $_POST[$key];
    }
    return $default;
}

function field_error($key)
{
    global $errors;
    if (empty($errors[$key])) {
        return "";
    }
    return '<p class="php-error" style="color:#b3261e; margin:4px 0 0; font-size:13px;">' . e($errors[$key]) . '</p>';
}

$adminName = e($_SESSION["user_name"] ?? "Admin");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/clothingstore/view/Admin/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Your Choice</title>
    <link rel="stylesheet" href="a_registration.css">
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="/clothingstore/view/shared.css">
</head>
<body id="top">
    <header class="site-header">
        <h1>YOUR CHOICE</h1>
        <p class="tagline">Your Style, Your Fashion!</p>
    </header>
    <hr>
    <table class="navigation">
        <tr>
            <td><a href="../Homepage/clothingstore.php">Home</a></td>
            <td><a href="../../Control/admin_dashboard_control.php">Dashboard</a></td>
            <td><a href="../Homepage/contact.php">Contact Us</a></td>
            <td><a href="../Login/logout.php">Logout</a></td>
            <td><a href="../Homepage/cart.php">Cart <span class="cart-count">0</span></a></td>
        </tr>
    </table>

    <main class="main-content admin-main">
        <section class="form-card admin-card">
            <span class="admin-tag">ADMIN PANEL</span>
            <h2>Admin Dashboard</h2>
            <p class="form-description">Welcome, <?php echo $adminName; ?>. Manage products, orders and users.</p>
            <p class="demo-note">Database connected: products, orders and users are saved in <strong>your_choice_db</strong>.</p>
            <div id="formMessages">
                <?php if ($success !== ""): ?>
                    <p style="color:#1b6b43; background:#e6f4ea; padding:10px; border-radius:6px;"><?php echo e($success); ?></p>
                <?php endif; ?>
                <?php if (!empty($errors["order"])): ?>
                    <p style="color:#b3261e; background:#fdecea; padding:10px; border-radius:6px;"><?php echo e($errors["order"]); ?></p>
                <?php endif; ?>
                <?php if (!empty($errors["user"])): ?>
                    <p style="color:#b3261e; background:#fdecea; padding:10px; border-radius:6px;"><?php echo e($errors["user"]); ?></p>
                <?php endif; ?>
            </div>
        </section>

        <section class="form-card admin-card">
            <h3>Add New Product</h3>
            <p class="form-description">Add a product to the catalog.</p>
            <form method="post" action="../../Control/admin_dashboard_control.php" novalidate>
                <input type="hidden" name="action" value="add_product">
                <table class="form-table">
                    <tr>
                        <td><label for="category">Category:</label></td>
                        <td>
                            <select id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Women" <?php echo old_post("category") === "Women" ? "selected" : ""; ?>>Women</option>
                                <option value="Men" <?php echo old_post("category") === "Men" ? "selected" : ""; ?>>Men</option>
                                <option value="Kids" <?php echo old_post("category") === "Kids" ? "selected" : ""; ?>>Kids</option>
                            </select>
                            <?php echo field_error("category"); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="product_name">Product Name:</label></td>
                        <td>
                            <input type="text" id="product_name" name="product_name" placeholder="e.g. Cotton Kurti" value="<?php echo e(old_post("product_name")); ?>" required>
                            <?php echo field_error("product_name"); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="price">Price (BDT):</label></td>
                        <td>
                            <input type="number" id="price" name="price" min="1" step="0.01" placeholder="e.g. 1200" value="<?php echo e(old_post("price")); ?>" required>
                            <?php echo field_error("price"); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="stock">Stock Quantity:</label></td>
                        <td>
                            <input type="number" id="stock" name="stock" min="0" step="1" placeholder="e.g. 10" value="<?php echo e(old_post("stock")); ?>" required>
                            <?php echo field_error("stock"); ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" class="button-cell">
                            <button type="submit" class="register-btn">Add Product</button>
                        </td>
                    </tr>
                </table>
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Category</th><th>Product</th><th>Price</th><th>Stock</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($adminProducts as $product): ?>
                            <tr>
                                <td><?php echo (int) $product["id"]; ?></td>
                                <td><?php echo e($product["category"]); ?></td>
                                <td><?php echo e($product["name"]); ?></td>
                                <td>BDT <?php echo e(number_format((float) $product["price"])); ?></td>
                                <td><?php echo (int) $product["stock"]; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($adminProducts)): ?>
                            <tr><td colspan="5">No products yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="form-card admin-card">
            <h3>Orders (Stock Analysis)</h3>
            <p class="form-description">Review stock before cancelling an order.</p>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Order</th><th>Customer</th><th>Item</th><th>Qty</th><th>Stock</th><th>Analysis</th><th>Total</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($adminOrders as $order): ?>
                            <?php
                            $stockQty = (int) $order["stock"];
                            $orderQty = (int) $order["qty"];
                            $stockClass = "stock-ok";
                            $stockLabel = "In stock";
                            if ($stockQty <= 0) {
                                $stockClass = "stock-out";
                                $stockLabel = "Out of stock";
                            } elseif ($stockQty < $orderQty) {
                                $stockClass = "stock-low";
                                $stockLabel = "Low stock (short by " . ($orderQty - $stockQty) . ")";
                            }
                            ?>
                            <tr>
                                <td>#<?php echo (int) $order["id"]; ?></td>
                                <td><?php echo e($order["customer"]); ?></td>
                                <td><?php echo e($order["item"]); ?></td>
                                <td><?php echo $orderQty; ?></td>
                                <td><?php echo $stockQty; ?></td>
                                <td><span class="stock-badge <?php echo $stockClass; ?>"><?php echo e($stockLabel); ?></span></td>
                                <td>BDT <?php echo e(number_format((float) $order["total"])); ?></td>
                                <td><?php echo e($order["status"]); ?></td>
                                <td>
                                    <?php if (strpos($order["status"], "Cancelled") === false): ?>
                                        <form method="post" action="../../Control/admin_dashboard_control.php" class="inline-form">
                                            <input type="hidden" name="action" value="cancel_order">
                                            <input type="hidden" name="order_id" value="<?php echo (int) $order["id"]; ?>">
                                            <button type="submit" class="danger-btn">Cancel Order</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="muted">Cancelled</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($adminOrders)): ?>
                            <tr><td colspan="9">No orders found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="form-card admin-card">
            <h3>Manage Users</h3>
            <p class="form-description">Remove Manager, Customer, or Delivery Staff from the database.</p>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Role</th><th>Name</th><th>Email</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($adminUsers as $user): ?>
                            <tr>
                                <td><?php echo (int) $user["id"]; ?></td>
                                <td><?php echo e($user["role"]); ?></td>
                                <td><?php echo e($user["name"]); ?></td>
                                <td><?php echo e($user["email"]); ?></td>
                                <td>
                                    <form method="post" action="../../Control/admin_dashboard_control.php" class="inline-form">
                                        <input type="hidden" name="action" value="remove_user">
                                        <input type="hidden" name="user_id" value="<?php echo (int) $user["id"]; ?>">
                                        <input type="hidden" name="role" value="<?php echo e($user["role"]); ?>">
                                        <button type="submit" class="danger-btn">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($adminUsers)): ?>
                            <tr><td colspan="5">No users found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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

    <a href="#top" class="fixed-contact">↑ Back to Top</a>

    <script src="../Homepage/cart.js"></script>
</body>
</html>

