<?php
session_start(); 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Connect to the database
    $conn = new mysqli("localhost", "root", "", "users");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare the SQL query to fetch the hashed password based on the username
    $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->bind_param("s", $_POST["username"]);
    $stmt->execute();
    $stmt->store_result();

    // Check if a user with the given username exists
    if ($stmt->num_rows == 1) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();
        
        // Verify the password
        if (password_verify($_POST["password"], $hashed_password)) {
            $_SESSION["loggedin"] = true;
            $_SESSION["username"] = $_POST["username"];
            header("location: home.php");
            exit();
        } else {
            $error_message = "Incorrect password.";
        }
    } else {
        $error_message = "Username not found.";
    }
    
    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/puntod1.jpg') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
            opacity: 0;
            animation: fadeIn 0.5s ease-in forwards;
            position: relative;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            position: absolute;
            top: 20px;
            left: 20px;
        }

        .logo img {
            width: 120px;
            height: auto;
        }

        .container {
            display: flex;
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            color: black;
            width: 800px;
            transition: transform 0.3s ease-in-out;
        }

        .container:hover {
            transform: scale(1.02);
        }

        .login-container {
            flex: 1;
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 10px;
            color: black;
        }

        .login-container h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .form-group { 
            margin-bottom: 20px; 
            text-align: left; 
        } 

        input[type="text"], input[type="username"], input[type="password"] { 
            width: 100%; 
            padding: 12px 20px; 
            border: 1px solid #ced4da; 
            border-radius: 10px; 
            box-sizing: border-box; 
            transition: border-color 0.3s; 
            font-size: 16px; 
            outline: none; 
        } 

        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .input-group label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .input-group input {
            width: 90%;
            padding: 10px;
            border: 1px solid #444;
            border-radius: 5px;
            background: #f9f9f9;
            color: black;
        }

        .btn {
            background-color: #5865f2;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn:hover {
            background-color: #4752c4;
        }

        .register-link, .forgot-password {
            margin-top: 10px;
            display: block;
            font-size: 14px;
            color: #5865f2;
        }

        .info-section {
            flex: 1;
            padding: 20px;
            text-align: center;
        }

        .info-section img {
            max-width: 100%;
            border-radius: 10px;
        }

        .error-message {
            color: red;
            font-size: 14px;
        }

        /* Enhanced responsive styles */

/* For screens smaller than 768px (tablets and mobile devices) */
@media screen and (max-width: 768px) {
    body {
        font-size: 15px; /* Adjust the base font size for readability */
    }

    .container {
        width: 90%; /* Ensure container is responsive */
        padding: 20px; /* Provide space around content */
        flex-direction: column; /* Stack content vertically */
        margin: 0 auto; /* Center the container */
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Add a soft shadow for depth */
    }

    .logo img {
        width: 100px; /* Resize the logo for smaller screens */
        margin-bottom: 20px; /* Space below the logo */
    }

    .login-container {
        padding: 30px; /* Reduce padding */
        background-color: #ffffff; /* Keep background white for readability */
        border-radius: 15px; /* Make the container edges more rounded */
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); /* Add a shadow to create depth */
    }

    .login-container h2 {
        font-size: 24px; /* Slightly larger text for the heading */
        margin-bottom: 15px; /* Space below the title */
        color: #333;
    }

    .form-group {
        margin-bottom: 15px; /* Reduce space between input fields */
    }

    input[type="text"], input[type="username"], input[type="password"] {
        font-size: 16px; /* Larger font size for readability */
        padding: 14px 18px; /* Increase padding for ease of use */
        border: 1px solid #ccc; /* Lighter border for a cleaner look */
        border-radius: 12px; /* Round the corners of the input fields */
        transition: all 0.3s ease-in-out; /* Smooth transition for hover effect */
    }

    input[type="text"]:focus, input[type="username"]:focus, input[type="password"]:focus {
        border-color: #5865f2; /* Highlight the input fields on focus */
        outline: none; /* Remove the default outline */
        box-shadow: 0 0 5px rgba(88, 101, 242, 0.5); /* Add a glow effect */
    }

    .btn {
        padding: 14px; /* Increase button padding */
        font-size: 18px; /* Larger font size for buttons */
        background-color: #5865f2; /* Bright blue color */
        border-radius: 10px; /* Rounded corners for buttons */
        transition: background-color 0.3s ease, transform 0.2s ease; /* Smooth transition for hover */
    }

    .btn:hover {
        background-color: #4752c4; /* Darken button color on hover */
        transform: translateY(-2px); /* Button lift effect */
    }

    .register-link, .forgot-password {
        font-size: 14px; /* Smaller font size for links */
        color: #5865f2; /* Blue color for links */
        text-decoration: none; /* Remove underline */
        margin-top: 10px; /* Space above the links */
        transition: color 0.3s ease; /* Smooth color change */
    }

    .register-link:hover, .forgot-password:hover {
        color: #4752c4; /* Darker blue on hover */
    }

    .info-section {
        padding: 15px; /* Add padding for spacing */
        margin-top: 20px; /* Space above the info section */
    }

    .info-section img {
        width: 100%; /* Make images responsive */
        border-radius: 10px; /* Rounded corners for images */
        object-fit: cover; /* Ensure images cover the container without distortion */
    }
}

/* For screens smaller than 480px (mobile phones) */
@media screen and (max-width: 480px) {
    .container {
        width: 100%; /* Full width for the container */
        padding: 15px; /* Reduced padding for mobile */
        margin: 0 auto; /* Center content */
    }

    .logo img {
        width: 80px; /* Further reduce logo size */
        margin-bottom: 15px; /* Less space below logo */
    }

    .login-container {
        padding: 25px; /* Reduce padding */
        background-color: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .login-container h2 {
        font-size: 22px; /* Slightly smaller font size */
        margin-bottom: 15px;
    }

    input[type="text"], input[type="username"], input[type="password"] {
        font-size: 14px; /* Adjust font size */
        padding: 12px 16px; /* Adjust padding */
        border-radius: 10px; /* Round corners for inputs */
    }

    .btn {
        padding: 16px; /* Adjust padding */
        font-size: 16px; /* Adjust font size */
    }

    .register-link, .forgot-password {
        font-size: 13px; /* Further reduce link font size */
        margin-top: 8px; /* Space above links */
    }

    .info-section {
        padding: 10px; /* Adjust padding for the info section */
    }

    .info-section img {
        width: 100%; /* Make images fit smaller screens */
        border-radius: 10px;
    }
}

    </style>
</head>
<body>
    <div class="logo">
    <a href="index.php">
    <img src="images/logo.png" alt="Logo">
</a>
    </div>

    <div class="container">
        <div class="login-container">
            <h2>Login</h2>
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <input type="submit" value="Login" class="btn">
            </form>
            <p>Don't have an account? <a href="register.php" class="register-link">Register here</a></p>
            <p><a href="forgot_password.php" class="forgot-password">Forgot Password?</a></p>

            <?php if (isset($error_message)) { ?>
                <p class="error-message"><?php echo $error_message; ?></p>
            <?php } ?>
        </div>
        <div class="info-section">
            <img src="images/logo.png" alt="Info Image">
            <h2>Welcome to Barangay Mambaling</h2>
            <p>Providing trusted medical services with care and expertise.</p>
        </div>
    </div>
</body>
 <!-- JAVASCRIPT FILES -->
 <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/Headroom.js"></script>
        <script src="js/jQuery.headroom.js"></script>
        <script src="js/slick.min.js"></script>
        <script src="js/custom.js"></script>
</html>
