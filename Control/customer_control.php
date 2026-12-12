<?php
// ============================================================
// Customer Registration - PHP Server-Side Validation
// File: Control/customer_control.php
// ============================================================

$errors  = [];
$success = "";

$name    = "";
$phone   = "";
$address = "";
$email   = "";

// If the page is opened directly (GET), send the user to the form
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/Customer/c_registration.html");
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// ---------- Read input safely ----------
$name    = isset($_POST["name"]) ? trim($_POST["name"]) : "";
$phone   = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
$address = isset($_POST["address"]) ? trim($_POST["address"]) : "";
$email   = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";
$confirm  = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";

// ---------- 1. Name: letters and spaces, at least 3 characters ----------
if (empty($name)) {
    $errors[] = "Name cannot be empty.";
} elseif (strlen($name) < 3 || !preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors[] = "Name must contain at least 3 characters and only letters.";
}

// ---------- 2. Phone number: 11-digit Bangladeshi number ----------
if (empty($phone)) {
    $errors[] = "Phone number cannot be empty.";
} elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors[] = "Enter a valid 11-digit Bangladeshi phone number.";
}

// ---------- 3. Address: at least 5 characters ----------
if (empty($address)) {
    $errors[] = "Address cannot be empty.";
} elseif (strlen($address) < 5) {
    $errors[] = "Address must contain at least 5 characters.";
}

// ---------- 4. Email ----------
if (empty($email)) {
    $errors[] = "Email cannot be empty.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

// ---------- 5. Password: 8+ chars, upper, lower, number, special ----------
$passwordPattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";

if ($password === "") {
    $errors[] = "Password cannot be empty.";
} elseif (!preg_match($passwordPattern, $password)) {
    $errors[] = "Password must contain at least 8 characters, uppercase, lowercase, number and special character.";
}

// ---------- 6. Confirm password ----------
if ($confirm === "") {
    $errors[] = "Please confirm your password.";
} elseif (strcmp($password, $confirm) !== 0) {
    $errors[] = "Passwords do not match.";
}

if (empty($errors)) {
    $success = "Customer registration validated successfully for " . $name . ".";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - Validation</title>
    <link rel="stylesheet" href="../view/Customer/c_registration.css">
</head>

<body id="top">

    <header class="site-header">
        <h1>YOUR CHOICE</h1>
        <p class="tagline">Your Style, Your Fashion!</p>
    </header>

    <hr>

    <table class="navigation">
        <tr>
            <td><a href="../view/Homepage/clothingstore.html">Home</a></td>
            <td><a href="../view/Homepage/about.html">About Us</a></td>
            <td><a href="../view/Homepage/contact.html">Contact Us</a></td>
            <td><a href="../view/Login/login.html">Login</a></td>
        </tr>
    </table>

    <main class="main-content">

        <section class="form-card">

            <span class="admin-tag">CUSTOMER</span>

            <h2>Customer Registration</h2>
            <p class="form-description">Create your customer account</p>

            <div id="formMessages">
                <?php foreach ($errors as $error): ?>
                    <p style="color:#b00020; background:#ffe6e6; padding:8px; border-radius:6px;">
                        <?php echo e($error); ?>
                    </p>
                <?php endforeach; ?>

                <?php if ($success !== ""): ?>
                    <p style="color:#1b5e20; background:#e6ffe6; padding:8px; border-radius:6px;">
                        <?php echo e($success); ?>
                    </p>
                <?php endif; ?>
            </div>

            <form id="customerForm" action="" method="post">

                <table class="form-table">

                    <tr>
                        <td><label for="name">Name:</label></td>
                        <td>
                            <input type="text" id="name" name="name"
                            placeholder="Enter your name"
                            value="<?php echo e($name); ?>" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="phone">Phone Number:</label></td>
                        <td>
                            <input type="tel" id="phone" name="phone"
                            placeholder="Enter your number"
                            value="<?php echo e($phone); ?>" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="address">Address:</label></td>
                        <td>
                            <textarea id="address" name="address" rows="3"
                            placeholder="Enter your address" required><?php echo e($address); ?></textarea>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="email">Email:</label></td>
                        <td>
                            <input type="email" id="email" name="email"
                            placeholder="Enter your email"
                            value="<?php echo e($email); ?>" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td>
                            <input type="password" id="password" name="password"
                            placeholder="Abcd@123" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="confirm_password">Confirm Password:</label></td>
                        <td>
                            <input type="password" id="confirm_password" name="confirm_password"
                            placeholder="Rewrite your password" required>
                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td class="button-cell">
                            <button type="reset" class="cancel-btn">Cancel</button>
                            <button type="submit" class="register-btn">Register</button>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" class="login-link">
                            Already have an account?
                            <a href="../view/Login/login.html">Login</a>
                        </td>
                    </tr>

                </table>

            </form>

        </section>

    </main>

    <footer class="site-footer">
        <h3>Contact Information</h3>
        <p>Email: your_choice@gmail.com</p>
        <p>Phone: 01311317311</p>
        <hr>
        <p>Copyright &copy; 2026 Online Clothing Store</p>
    </footer>

    <a href="../view/Homepage/clothingstore.html" class="fixed-contact">Back to Home</a>

</body>

</html>
