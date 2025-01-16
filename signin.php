<?php
    include "connect.php";
    include "Includes/functions/functions.php";
    include "Includes/templates/header.php";
    include "Includes/templates/navbar.php";

    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Retrieve form data
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirmPassword']; // Match this name with form

        // Basic validation
        if (empty($email) || empty($password) || empty($confirm_password)) {
            echo "Please fill in all fields.";
        } elseif ($password !== $confirm_password) {
            echo "Passwords do not match.";
        } else {
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            try {
                // Prepare an SQL statement using PDO
                $stmt = $con->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':password', $hashed_password);

                // Execute the query
                if ($stmt->execute()) {
                    echo "Registration successful!";
                    // Redirect to login page after successful registration
                    header("Location: login.php");
                    exit();
                } else {
                    echo "Error: Unable to execute the query.";
                }
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .signin-form {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
        }
        .signin-form h2 {
            margin-bottom: 20px;
            font-size: 24px;
            text-align: center;
        }
        .signin-form input[type="email"],
        .signin-form input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .signin-form button {
            width: 100%;
            padding: 10px;
            background-color: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .signin-form button:hover {
            background-color: #27ae60;
        }
        .error {
            color: red;
            font-size: 14px;
        }
    </style>

    <script>
        function validateSignInForm() {
            var email = document.forms["signInForm"]["email"].value;
            var password = document.forms["signInForm"]["password"].value;
            var confirmPassword = document.forms["signInForm"]["confirmPassword"].value;

            if (email == "" || password == "" || confirmPassword == "") {
                document.getElementById("error-msg").innerHTML = "All fields are required!";
                return false;
            }

            if (password !== confirmPassword) {
                document.getElementById("error-msg").innerHTML = "Passwords do not match!";
                return false;
            }

            return true;
        }
    </script>
</head>
<body>
    <div class="signin-form">
        <h2>Sign In</h2>
        <form name="signInForm" action="signin.php" method="POST" onsubmit="return validateSignInForm()">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <input type="password" name="confirmPassword" placeholder="Confirm Password">
            <div id="error-msg" class="error"></div>
            <button type="submit">Sign In</button>
        </form>
    </div>
</body>
</html>
