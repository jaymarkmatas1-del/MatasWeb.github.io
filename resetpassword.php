<?php
session_start();

// Connect to the database
$conn = new mysqli("localhost", "root", "", "users");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $error = "New password and confirm password do not match!";
    } else {
        // Fetch user details from database
        $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($hashed_password);
            $stmt->fetch();
            
            if (password_verify($current_password, $hashed_password)) {
                // Hash new password
                $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                // Update password in database
                $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
                $update_stmt->bind_param("ss", $new_hashed_password, $email);
                
                if ($update_stmt->execute()) {
                    $success = "Password updated successfully! Please log in with your new password.";
                    header("Location: profile.php");
                    exit();
                } else {
                    $error = "Error updating password. Please try again.";
                }
                
                $update_stmt->close();
            } else {
                $error = "Invalid current password!";
            }
        } else {
            $error = "Email not found!";
        }
        
        $stmt->close();
    }
}
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mediplus - Reset Password</title>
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
        .reset-container {
            flex: 1;
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 10px;
            color: black;
        }
        .reset-container h2 {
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
        .info-section {
            flex: 1;
            padding: 20px;
            text-align: center;
        }
        .info-section img {
            max-width: 100%;
            border-radius: 10px;
        }
        .back-link {
            margin-top: 15px;
            display: block;
            font-size: 14px;
            color: #5865f2;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }

        /* Add this code below your current CSS */

/* For screens smaller than 768px (tablets and mobile devices) */
@media screen and (max-width: 768px) {
    body {
        font-size: 15px; /* Adjust font size for smaller screens */
    }

    .container {
        width: 90%; /* Ensure container is responsive */
        padding: 20px; /* Provide space around content */
        flex-direction: column; /* Stack content vertically */
        margin: 0 auto; /* Center the container */
    }

    .logo img {
        width: 100px; /* Resize the logo for smaller screens */
        margin-bottom: 20px; /* Space below the logo */
    }

    .reset-container {
        padding: 30px; /* Reduce padding for smaller screens */
        background-color: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); /* Soft shadow */
    }

    .reset-container h2 {
        font-size: 24px; /* Adjust heading font size */
        margin-bottom: 15px; /* Reduce space below title */
    }

    .input-group input {
        font-size: 16px; /* Larger font size for easier readability */
        padding: 14px 18px; /* Increased padding */
        border-radius: 12px; /* Round the corners of the input fields */
        width: 100%; /* Make inputs full width */
    }

    .btn {
        padding: 14px; /* Increase padding for better clickability */
        font-size: 18px; /* Larger font size for buttons */
        background-color: #5865f2;
        border-radius: 10px; /* Rounded corners */
        transition: background-color 0.3s ease, transform 0.2s ease; /* Smooth transition */
    }

    .btn:hover {
        background-color: #4752c4; /* Darker button color on hover */
        transform: translateY(-2px); /* Slight lift effect */
    }

    .back-link {
        font-size: 14px; /* Adjust font size for links */
        margin-top: 8px; /* Space above the link */
    }

    .info-section {
        padding: 15px; /* Adjust padding for smaller screens */
    }

    .info-section img {
        width: 100%; /* Make images responsive */
        border-radius: 10px;
    }
}

/* For screens smaller than 480px (mobile phones) */
@media screen and (max-width: 480px) {
    .container {
        width: 100%; /* Full width for mobile screens */
        padding: 15px; /* Reduce padding */
        margin: 0 auto; /* Center content */
    }

    .logo img {
        width: 80px; /* Smaller logo size for mobile */
        margin-bottom: 15px; /* Less space below the logo */
    }

    .reset-container {
        padding: 20px; /* Reduce padding for mobile */
        background-color: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Keep shadow effect */
    }

    .reset-container h2 {
        font-size: 22px; /* Adjust heading font size */
        margin-bottom: 15px;
    }

    .input-group input {
        font-size: 14px; /* Adjust input font size */
        padding: 12px 16px; /* Adjust padding */
        border-radius: 10px; /* Round corners */
        width: 100%; /* Full width inputs for mobile */
    }

    .btn {
        padding: 16px; /* Adjust padding */
        font-size: 16px; /* Adjust font size for smaller buttons */
    }

    .back-link {
        font-size: 13px; /* Smaller font size for links */
        margin-top: 6px; /* Space above the link */
    }

    .info-section {
        padding: 10px; /* Reduced padding for mobile */
    }

    .info-section img {
        width: 100%; /* Make images responsive */
        border-radius: 10px;
    }
}

    </style>
</head>
<body>
<div class="logo">
    <img src="images/logo.png" alt="Mediplus Logo">
</div>
<div class="container">
    <div class="reset-container">
        <h2>Reset Your Password</h2>
        <p>Update your password securely.</p>
        <form method="POST" action="">
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="input-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" placeholder="Enter your current password" required>
            </div>
            <div class="input-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" placeholder="Enter your new password" required>
            </div>
            <div class="input-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your new password" required>
            </div>
            
            <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
            <?php if (isset($success)) { echo "<p style='color:green;'>$success</p>"; } ?>
            
            <button type="submit" class="btn">Reset Password</button>
        </form>
        <a href="profile.php" class="back-link">Back to profile</a>
    </div>
    <div class="info-section">
        <img src="images/logo.png" alt="logo">
        <h2>Secure Your Account</h2>
        <p>Ensure your password is strong and unique.</p>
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
