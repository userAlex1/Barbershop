<?php
ob_start();
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "connect.php"; // Ensure this connects with PDO
include "Includes/functions/functions.php";
include "Includes/templates/header.php";
include "Includes/templates/navbar.php";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare and validate user credentials
    $stmt = $con->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(":email", $email);
    
    // Execute the statement
    if ($stmt->execute()) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if a user exists with the provided email
        if ($user) {
            // If the user exists, verify the password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];

                // Redirect to appointment.php after successful login
                header("Location: appointment.php");
                exit();
            } else {
                // Password is incorrect
                $error_message = "Invalid password.";
            }
        } else {
            // User with this email does not exist
            $error_message = "This email is not registered.";
        }
    } else {
        // Handle potential execution error
        $error_message = "Error executing query: " . $stmt->errorInfo()[2];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #F0FFFF;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-form {
            background-color: #6B8E23;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
        }
        .login-form h2 {
            margin-bottom: 20px;
            font-size: 24px;
            text-align: center;
        }
        .login-form input[type="text"],
        .login-form input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .login-form button {
            width: 100%;
            padding: 10px;
            background-color: #87CEEB;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 10px;
        }
        .login-form button:hover {
            background-color: #6495ED;
        }
        .error {
            color: red;
            font-size: 14px;
        }
        .signup-link {
            text-align: center;
            margin-top: 10px;
        }
        .signup-link a {
            color: white;
            text-decoration: underline;
        }
    </style>

    <script>
        function validateForm() {
            var username = document.forms["loginForm"]["email"].value;
            var password = document.forms["loginForm"]["password"].value;
            if (username == "" || password == "") {
                document.getElementById("error-msg").innerHTML = "Both fields are required!";
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="login-form">
        <h2>Login</h2>
        <form name="loginForm" action="login.php" method="POST" onsubmit="return validateForm()">
            <input type="text" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <div id="error-msg" class="error">
                <?php if (isset($error_message)) { echo $error_message; } ?>
            </div>
            <button type="submit">Login</button>
        </form>

        <!-- Sign In link for new users -->
        <div class="signup-link">
            <p>New user? <a href="signin.php">Sign in here</a></p>
        </div>
    </div>
</body>
</html>
