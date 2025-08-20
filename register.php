<?php
session_start();

// Capture user input
$Firstname = isset($_POST["Firstname"]) ? htmlspecialchars($_POST["Firstname"]) : "";
$Lastname = isset($_POST["Lastname"]) ? htmlspecialchars($_POST["Lastname"]) : "";
$username = isset($_POST["username"]) ? htmlspecialchars($_POST["username"]) : "";
$email = isset($_POST["email"]) ? htmlspecialchars($_POST["email"]) : "";
$phone = isset($_POST["phone"]) ? htmlspecialchars($_POST["phone"]) : "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Create a connection to the database
    $conn = new mysqli("localhost", "root", "", "users");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $password = $_POST["password"];

    // Validate password
    if (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password)) {
        $error_message = "Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.";
    } else {
        // Check if username already exists
        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = $conn->query($sql);

        if ($result->num_rows == 0) {
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert the user data into the database (including phone and created_at)
            $created_at = date('Y-m-d H:i:s');  // Current date and time for created_at
            $sql = "INSERT INTO users (Firstname, Lastname, username, email, password, phone, created_at) 
                    VALUES ('$Firstname', '$Lastname', '$username', '$email', '$hashed_password', '$phone', '$created_at')";

            if ($conn->query($sql) === TRUE) {
                // Redirect to login page upon successful registration
                header("location: login.php");
                exit();
            } else {
                $error_message = "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            $error_message = "Username already taken.";
        }
    }
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mediplus - Register</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/puntod1.jpg') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            opacity: 0;
            animation: fadeIn 0.5s ease-in forwards;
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
            width: 120px; /* Adjust size as needed */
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
        .register-container {
            flex: 1;
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 10px;
            color: black;
        }
        .register-container h2 {
            color: #333;
            margin-bottom: 20px;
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
        .login-link {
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

        /* Add this code below your current CSS */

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

    .register-container {
        padding: 30px; /* Reduce padding */
        background-color: #ffffff; /* Keep background white for readability */
        border-radius: 15px; /* Make the container edges more rounded */
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); /* Add a shadow to create depth */
    }

    .register-container h2 {
        font-size: 24px; /* Slightly larger text for the heading */
        margin-bottom: 15px; /* Space below the title */
        color: #333;
    }

    .input-group {
        margin-bottom: 15px; /* Reduce space between input fields */
    }

    .input-group input {
        font-size: 16px; /* Larger font size for readability */
        padding: 14px 18px; /* Increase padding for ease of use */
        border: 1px solid #ccc; /* Lighter border for a cleaner look */
        border-radius: 12px; /* Round the corners of the input fields */
        transition: all 0.3s ease-in-out; /* Smooth transition for hover effect */
    }

    .input-group input:focus {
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

    .login-link {
        font-size: 14px; /* Smaller font size for links */
        color: #5865f2; /* Blue color for links */
        text-decoration: none; /* Remove underline */
        margin-top: 10px; /* Space above the links */
        transition: color 0.3s ease; /* Smooth color change */
    }

    .login-link:hover {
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

    .register-container {
        padding: 20px; /* Reduce padding */
        background-color: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .register-container h2 {
        font-size: 22px; /* Slightly smaller font size */
        margin-bottom: 15px;
    }

    .input-group input {
        font-size: 14px; /* Adjust font size */
        padding: 12px 16px; /* Adjust padding */
        border-radius: 10px; /* Round corners for inputs */
    }

    .btn {
        padding: 16px; /* Adjust padding */
        font-size: 16px; /* Adjust font size */
    }

    .login-link {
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
        <div class="register-container">
            <h2>Create an Account</h2>
            <p>Join us today!</p>
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <div class="input-group">
        <label for="Firstname">First Name</label>
        <input type="text" id="Firstname" name="Firstname" value="<?php echo $Firstname; ?>" placeholder="Enter your First name" required>
    </div>
    <div class="input-group">
        <label for="Lastname">Last Name</label>
        <input type="text" id="Lastname" name="Lastname" value="<?php echo $Lastname; ?>" placeholder="Enter your Lastname" required>
    </div>
    <div class="input-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?php echo $username; ?>" placeholder="Enter your username" required>
    </div>
    <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo $email; ?>" placeholder="Enter your email" required>
    </div>
    <div class="input-group">
        <label for="phone">Phone</label>
        <input type="text" id="phone" name="phone" value="<?php echo $phone; ?>" placeholder="Enter your phone number" required>
    </div>
    <div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
    </div>
    <?php if (!empty($error_message)) { echo "<p style='color:red;'>$error_message</p>"; } ?>
    <button type="submit" class="btn">Register</button>
</form>

            <a href="login.php" class="login-link">Already have an account? Log in</a>
        </div>
        <div class="info-section">
            <img src="images/logo.png" alt="logo">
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
