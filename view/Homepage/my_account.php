<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (empty($_SESSION["logged_in"]) || ($_SESSION["user_type"] ?? "") !== "customer") {
    $_SESSION["form_errors"] = ["name" => "Please log in as a customer to access this page."];
    header("Location: /clothingstore/view/Login/login.php");
    exit;
}

require_once __DIR__ . "/../../model/customer_db.php";

$errors = [];
$success = "";
$profile = $_SESSION["customer_profile"] ?? ["name" => ($_SESSION["user_name"] ?? ""), "phone" => "", "address" => "", "email" => ""];
$customerId = (int) ($_SESSION["user_id"] ?? 0);

/* Always show the latest saved details from the database. */
try {
    if ($customerId > 0) {
        $saved = db_find_customer_by_id($customerId);
        if ($saved) {
            $profile = [
                "name"    => (string) $saved["name"],
                "phone"   => (string) $saved["phone"],
                "address" => (string) $saved["address"],
                "email"   => (string) $saved["email"],
            ];
        }
    }
} catch (Throwable $e) {
    // Keep session values if the database is temporarily unavailable.
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = isset($_POST["name"]) ? trim((string)$_POST["name"]) : "";
    $phone = isset($_POST["phone"]) ? trim((string)$_POST["phone"]) : "";
    $address = isset($_POST["address"]) ? trim((string)$_POST["address"]) : "";
    $email = isset($_POST["email"]) ? trim((string)$_POST["email"]) : "";
    $password = isset($_POST["password"]) ? (string)$_POST["password"] : "";
    $confirm = isset($_POST["confirm_password"]) ? (string)$_POST["confirm_password"] : "";

    if ($name === "" || strlen($name) < 3 || !preg_match("/^[A-Za-z ]+$/", $name)) {
        $errors["name"] = "Name must be at least 3 letters.";
    }
    if ($phone !== "" && !preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors["phone"] = "Enter a valid 11-digit Bangladeshi phone number.";
    }
    if ($address !== "" && strlen($address) < 5) {
        $errors["address"] = "Address must be at least 5 characters.";
    }
    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address.";
    }
    if ($password !== "" || $confirm !== "") {
        $passwordPattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";
        if ($password === "" || !preg_match($passwordPattern, $password)) {
            $errors["password"] = "Password must contain 8+ chars, upper, lower, number, special character.";
        } elseif (strcmp($password, $confirm) !== 0) {
            $errors["confirm_password"] = "Passwords do not match.";
        }
    }

    $profile = ["name" => $name, "phone" => $phone, "address" => $address, "email" => $email];

    if (empty($errors)) {
        try {
            if ($customerId <= 0) {
                $errors["name"] = "Session expired. Please log in again.";
            } elseif (db_customer_email_used_by_other($email, $customerId)) {
                $errors["email"] = "This email is already used by another account.";
            } else {
                db_update_customer_profile($customerId, [
                    "name"          => $name,
                    "phone"         => $phone,
                    "address"       => $address,
                    "email"         => $email,
                    "password_hash" => ($password !== "") ? password_hash($password, PASSWORD_DEFAULT) : "",
                ]);
                $_SESSION["customer_profile"] = $profile;
                $_SESSION["user_name"] = $name; // keep session name in sync
                $success = "Profile updated and saved to the database.";
            }
        } catch (Throwable $e) {
            $errors["name"] = "Database error: could not save your profile right now.";
        }
    }
}

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
function field_error($k) { global $errors; return empty($errors[$k]) ? "" : '<p class="php-error" style="color:#b3261e;margin:4px 0 0;font-size:13px;">'.e($errors[$k]).'</p>'; }
$customerName = e($profile["name"] ?: ($_SESSION["user_name"] ?? "Customer"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Your Choice</title>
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
            <td><a href="my_account.php">My Account</a></td>
            <td><a href="my_orders.php">My Orders</a></td>
            <td><a href="wishlist.php">Wishlist <span class="wishlist-count">0</span></a></td>
            <td><a href="../Login/logout.php">Logout</a></td>
            <td><a href="cart.php">Cart <span class="cart-count">0</span></a></td>
        </tr>
    </table>

    <main class="main-content">
        <section class="home-card">
            <h2>My Account</h2>
            <p class="section-text">Welcome, <?php echo $customerName; ?>. Manage your profile, wishlist and orders.</p>
            <div class="account-links">
                <a class="btn light" href="wishlist.php">My Wishlist</a>
                <a class="btn light" href="my_orders.php">My Orders</a>
                <a class="btn light" href="cart.php">My Cart</a>
            </div>
        </section>

        <section class="home-card" style="margin-top:24px;">
            <h2>Edit Profile</h2>
            <p class="section-text">Update your details. Changes are saved to the database. Leave password blank to keep the current one.</p>
            <?php if ($success): ?><p style="color:#1b6b43;background:#e6f4ea;padding:10px;border-radius:6px;text-align:center;"><?php echo e($success); ?></p><?php endif; ?>
            <form id="profileForm" method="post" action="my_account.php" novalidate data-name="<?php echo e($profile["name"]); ?>" data-phone="<?php echo e($profile["phone"]); ?>" data-address="<?php echo e($profile["address"]); ?>" data-email="<?php echo e($profile["email"]); ?>">
                <table class="form-table profile-table">
                    <tr><td><label for="pname">Name:</label></td><td><input id="pname" name="name" type="text" value="<?php echo e($profile["name"]); ?>" required><?php echo field_error("name"); ?></td></tr>
                    <tr><td><label for="pphone">Phone:</label></td><td><input id="pphone" name="phone" type="text" value="<?php echo e($profile["phone"]); ?>" placeholder="01XXXXXXXXX"><?php echo field_error("phone"); ?></td></tr>
                    <tr><td><label for="paddress">Address:</label></td><td><textarea id="paddress" name="address" rows="3"><?php echo e($profile["address"]); ?></textarea><?php echo field_error("address"); ?></td></tr>
                    <tr><td><label for="pemail">Email:</label></td><td><input id="pemail" name="email" type="email" value="<?php echo e($profile["email"]); ?>"><?php echo field_error("email"); ?></td></tr>
                    <tr><td><label for="ppass">New Password:</label></td><td><input id="ppass" name="password" type="password" placeholder="Leave blank to keep current"><?php echo field_error("password"); ?></td></tr>
                    <tr><td><label for="pconfirm">Confirm Password:</label></td><td><input id="pconfirm" name="confirm_password" type="password"><?php echo field_error("confirm_password"); ?></td></tr>
                    <tr><td colspan="2" class="button-cell"><button type="submit" class="register-btn">Save Profile</button></td></tr>
                </table>
            </form>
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



