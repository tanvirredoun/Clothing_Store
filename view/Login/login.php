
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Your Choice - Login</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <h1>Your Choice</h1>

    <table width="100%">
        <tr>
            <td align="center">
                <a href="../Homepage/clothingstore.php">Home</a>
            </td>

            <td align="center">
                <a href="../Homepage/about.php">About</a>
            </td>

            <td align="center">
                <a href="../Homepage/contact.php">Contact Us</a>
            </td>
        </tr>
    </table>

    <hr>

    <h2>Login</h2>

    <form id="loginForm" method="post" action="../../Control/login_control.php" novalidate>

        <table>

            <tr>
                <td>Select User Type:</td>

                <td>
                    <select name="user_type" id="user_type" required>

                        <option value="">Select an option</option>

                        <option value="admin">Admin</option>

                        <option value="customer">Customer</option>

                        <option value="manager">Manager</option>

                        <option value="deliverystaff">Delivery Staff</option>

                    </select>
                </td>
            </tr>


            <tr>
                <td>Name:</td>

                <td>
                    <input type="text"
                    name="name"
                    id="name"
                    placeholder="Enter your name"
                    required>
                </td>
            </tr>


            <tr>
                <td>Password:</td>

                <td>
                    <input type="password"
                    name="password"
                    id="password"
                    placeholder="Enter your password"
                    required>
                </td>
            </tr>


            <tr>
                <td>
                    <button type="reset">Cancel</button>
                </td>

                <td>
                    <button type="submit" id="loginBtn">Login</button>
                </td>
            </tr>

        </table>

    </form>


    <!-- Display Validation Messages -->

    <div id="formMessages"></div>


    <hr>

    <p>Don't have an account?</p>

    <p>
        <a href="../Customer/c_registration.php">Register</a>
    </p>

    <hr>

    <p>Copyright &copy; 2026 Her Choice</p>


    <!-- JavaScript File -->

    <script src="login.js"></script>

</body>

</html>
