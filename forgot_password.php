<?php
// Start session and initialize messages
session_start();
$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Connect to the database
    $conn = new mysqli("localhost", "root", "", "users");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Step 1: Handle email submission for sending reset token
    if (isset($_POST["email"]) && !isset($_POST["reset_token"])) {
        // Capture and sanitize email
        $email = htmlspecialchars($_POST["email"]);

        // Check if the email exists in the users table
        $stmt = $conn->prepare("SELECT username FROM users WHERE email = ?");
        if ($stmt === false) {
            die("Error preparing the SQL statement: " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            // Generate a secure reset token
            $reset_token = bin2hex(random_bytes(16));
            $expire_time = date("Y-m-d H:i:s", strtotime("+1 hour"));

            // Store the reset token and expiry in the database
            $stmt = $conn->prepare("INSERT INTO password_reset_requests (email, reset_token, reset_token_expiry) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $email, $reset_token, $expire_time);
            $stmt->execute();

            // Redirect and add token to the URL (search bar)
            header("Location: " . $_SERVER['PHP_SELF'] . "?reset_token=" . $reset_token);
            exit();
        } else {
            $error_message = "No account found with that email address.";
        }
    }

    // Step 2: Handle reset token validation and new password submission
    if (isset($_POST["reset_token"]) && isset($_POST["new_password"]) && isset($_POST["confirm_password"])) {
        $reset_token = htmlspecialchars($_POST["reset_token"]);
        $new_password = htmlspecialchars($_POST["new_password"]);
        $confirm_password = htmlspecialchars($_POST["confirm_password"]);

        if ($new_password !== $confirm_password) {
            $error_message = "Passwords do not match.";
        } else {
            // Validate reset token from database
            $stmt = $conn->prepare("SELECT email, reset_token_expiry FROM password_reset_requests WHERE reset_token = ?");
            $stmt->bind_param("s", $reset_token);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows == 1) {
                $stmt->bind_result($email, $reset_token_expiry);
                $stmt->fetch();

                $current_time = new DateTime();
                $expiry_time = new DateTime($reset_token_expiry);
                $interval = $current_time->diff($expiry_time);
                $minutes_since_token = $interval->i;

                if ($minutes_since_token > 60) {
                    $error_message = "The reset token has expired.";
                } else {
                    // Update the password securely
                    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
                    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
                    $stmt->bind_param("ss", $hashed_password, $email);
                    $stmt->execute();

                    // Delete the used reset token from the database
                    $stmt = $conn->prepare("DELETE FROM password_reset_requests WHERE email = ?");
                    $stmt->bind_param("s", $email);
                    $stmt->execute();

                    $success_message = "Your password has been successfully updated! You can now login.";
                }
            } else {
                $error_message = "Invalid reset token.";
            }
        }
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="styles.css">
</head>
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

.forgot-password-container {
    flex: 1;
    text-align: center;
    padding: 60px;
    background: white;
    border-radius: 10px;
    color: black;
}

.forgot-password-container h2 {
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

.error-message, .success-message {
    color: red;
    font-size: 14px;
}

.success-message {
    color: green;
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

    .forgot-password-container {
        padding: 30px; /* Reduce padding */
        background-color: #ffffff; /* Keep background white for readability */
        border-radius: 15px; /* Make the container edges more rounded */
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); /* Add a shadow to create depth */
    }

    .forgot-password-container h2 {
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

    .forgot-password-container {
        padding: 20px; /* Reduce padding */
        background-color: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .forgot-password-container h2 {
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
<body>
    <div class="logo">
        <a href="index.php">
            <img src="images/logo.png" alt="Logo">
        </a>
    </div>

    <div class="container">
        <div class="forgot-password-container">
            <h2>Forgot Your Password?</h2>
            <p>Enter your email address to receive a password reset token.</p>

            <!-- Forgot Password Form -->
            <?php if (!isset($_GET['reset_token'])) { ?>
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="input-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <button type="submit" class="btn">Submit</button>
                </form>
            <?php } ?>

            <!-- Reset Token & New Password Form -->
            <?php if (isset($_GET['reset_token']) && !empty($_GET['reset_token'])) { ?>
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="input-group">
                        <label for="reset_token">Reset Token</label>
                        <input type="text" id="reset_token" name="reset_token" required>
                    </div>
                    <div class="input-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" required>
                    </div>
                    <div class="input-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn">Reset Password</button>
                </form>
            <?php } ?>

            <?php if (!empty($error_message)) { echo "<p class='error-message'>$error_message</p>"; } ?>
            <?php if (!empty($success_message)) { echo "<p class='success-message'>$success_message</p>"; } ?>

            <p><a href="login.php" class="login-link">Back to Login</a></p>
        </div>

        <div class="info-section">
            <img src="images/logo.png" alt="logo">
            <h2>Welcome to Barangay Mambaling</h2>
            <p>Providing trusted medical services with care and expertise.</p>
        </div>
    </div>
</body>
</html>
