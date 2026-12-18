<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Your Choice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="/clothingstore/view/shared.css">
</head>

<body>

    <h1 align="center">YOUR CHOICE</h1>

    <p align="center">Your Style, Your Fashion!</p>

    <table class="navigation" width="100%">
        <tr>
            <td align="center"><a href="clothingstore.php">Home</a></td>
            <td align="center"><a href="about.php">About Us</a></td>
            <td align="center"><a href="contact.php">Contact Us</a></td>
            <td align="right"><a href="../Login/login.php">Login</a></td>
                    <td><a href="cart.php">Cart <span class="cart-count">0</span></a></td>
        </tr>
    </table>

    <hr>

    <h2 align="center">Contact Us</h2>

    <p align="center">
        Have a question about an order or a product? We are happy to help.
    </p>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th width="35%">How to Reach Us</th>
            <th>Details</th>
        </tr>
        <tr>
            <td><b>Email</b></td>
            <td><a href="mailto:your_choice@gmail.com">your_choice@gmail.com</a></td>
        </tr>
        <tr>
            <td><b>Phone</b></td>
            <td><a href="tel:+8801311317311">01311317311</a></td>
        </tr>
        <tr>
            <td><b>Address</b></td>
            <td>House 12, Road 5, Dhanmondi, Dhaka 1205, Bangladesh</td>
        </tr>
        <tr>
            <td><b>Opening Hours</b></td>
            <td>Saturday - Thursday, 10:00 AM - 8:00 PM</td>
        </tr>
    </table>

    <hr>

    <h3 align="center">Send Us a Message</h3>

    <form action="#" method="post">
        <table width="100%" cellpadding="10">
            <tr>
                <td width="25%"><label for="cname">Your Name:</label></td>
                <td><input type="text" id="cname" name="cname" placeholder="Enter your name" required></td>
            </tr>
            <tr>
                <td><label for="cemail">Email:</label></td>
                <td><input type="email" id="cemail" name="cemail" placeholder="Enter your email" required></td>
            </tr>
            <tr>
                <td><label for="cmessage">Message:</label></td>
                <td><textarea id="cmessage" name="cmessage" rows="5" cols="40" placeholder="Write your message" required></textarea></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="reset">Clear</button>
                    <button type="submit">Send Message</button>
                </td>
            </tr>
        </table>
    </form>

    <hr>

    <p align="center">
        <a href="clothingstore.php">&larr; Back to Home</a>
    </p>

    <hr>

    <p align="center">Copyright &copy; 2026 Online Clothing Store</p>


    <hr>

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
