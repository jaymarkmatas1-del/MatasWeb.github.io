<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Connect to the database
$conn = new mysqli("localhost", "root", "", "users");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the logged-in user's username
$username = $_SESSION['username'];

// Fetch user data from the database
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
} else {
    die("User not found.");
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">

        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;300;400;700;900&display=swap" rel="stylesheet">

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link rel="stylesheet" href="css/slick.css"/>

        <link href="css/tooplate-little-fashion.css" rel="stylesheet">
    <style>
        /* Global styles */
       /* Global Styles */
/* Define custom CSS Variables */
:root {
    --primary-color: #27ae60;  /* Green */
    --secondary-color: #2ecc71; /* Lighter Green */
    --accent-color: #2980b9;  /* Blue */
    --background-light: #f4f7fc; /* Light background */
    --background-dark: #34495e; /* Dark background */
    --text-light: #ecf0f1;  /* Light text */
    --text-dark: #333;  /* Dark text */
    --input-border: #ccc;
    --shadow-light: rgba(0, 0, 0, 0.1);
    --shadow-dark: rgba(0, 0, 0, 0.2);
    --shadow-hover: rgba(0, 0, 0, 0.15);
}

/* Global Styles */
body {
    font-family: 'Arial', sans-serif;
    background-color: var(--background-light);
    color: var(--text-dark);
    margin: 0;
    padding: 0;
    line-height: 1.6;
    transition: background-color 0.3s ease, color 0.3s ease;
    overflow-x: hidden;
    scroll-behavior: smooth;
}

/* Profile Container */
.profile-container {
    width: 90%;
    max-width: 900px;
    margin: 50px auto;
    background: rgba(255, 255, 255, 0.8);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 8px 16px var(--shadow-light);
    backdrop-filter: blur(10px);
    transition: box-shadow 0.3s ease, transform 0.3s ease, backdrop-filter 0.3s ease;
}

.profile-container:hover {
    box-shadow: 0 16px 32px var(--shadow-dark);
    transform: translateY(-5px);
    backdrop-filter: blur(20px);
}

/* Profile Heading */
.profile-container h1 {
    text-align: center;
    color: var(--primary-color);
    margin-bottom: 30px;
    font-size: 3rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    transition: color 0.3s ease;
    text-shadow: 2px 2px 5px var(--shadow-light);
}

.profile-container h1:hover {
    color: var(--secondary-color);
    text-shadow: 2px 2px 8px var(--shadow-dark);
}

/* Profile Image */
.profile-image {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    margin: 0 auto;
    border: 4px solid var(--primary-color);
    box-shadow: 0 4px 12px var(--shadow-light);
    transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease, border-color 0.3s ease;
}

.profile-image:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 24px var(--shadow-dark);
    border-color: var(--secondary-color);
    filter: brightness(1.1);
}

/* Profile Details */
.profile-details {
    margin-bottom: 30px;
}

.profile-details p {
    font-size: 1.15rem;
    margin: 12px 0;
    padding: 10px;
    border-radius: 6px;
    background-color: rgba(255, 255, 255, 0.7);
    transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 8px var(--shadow-light);
}

.profile-details p:hover {
    background-color: #ecf0f1;
    transform: translateX(5px);
    box-shadow: 0 8px 16px var(--shadow-dark);
}

.profile-details p strong {
    color: var(--primary-color);
    font-weight: bold;
}

/* Buttons */
.btn {
    display: inline-block;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 14px 22px;
    border-radius: 8px;
    text-decoration: none;
    text-align: center;
    margin: 12px;
    font-size: 1.1rem;
    box-shadow: 0 4px 8px var(--shadow-light);
    transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease, opacity 0.3s ease;
    cursor: pointer;
}

.btn:hover {
    background: linear-gradient(135deg, #1e8449, var(--primary-color));
    transform: translateY(-3px);
    box-shadow: 0 8px 16px var(--shadow-dark);
    opacity: 0.9;
}

.btn:active {
    transform: translateY(1px);
}

/* Layout Enhancements */
.profile-details {
    border-bottom: 2px solid var(--input-border);
    padding-bottom: 20px;
}

/* Button Container */
.btn-container {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
}

/* Home Button Styling */
.home-btn-container {
    text-align: center;
    margin-top: 20px;
}

.home-btn {
    display: inline-block;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 14px 22px;
    font-size: 1.1rem;
    border-radius: 8px;
    cursor: pointer;
    border: none;
    text-decoration: none;
    transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
}

.home-btn:hover {
    background: linear-gradient(135deg, #1e8449, var(--primary-color));
    transform: translateY(-3px);
    box-shadow: 0 8px 16px var(--shadow-dark);
}

.home-btn:active {
    transform: translateY(1px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .profile-container {
        width: 95%;
        padding: 20px;
    }

    .profile-container h1 {
        font-size: 2.2rem;
    }

    .profile-image {
        width: 120px;
        height: 120px;
    }

    .profile-details p {
        font-size: 1rem;
    }

    .btn, .home-btn {
        font-size: 1rem;
        padding: 12px 18px;
    }

    .btn-container {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .profile-container {
        padding: 15px;
    }

    .profile-container h1 {
        font-size: 1.8rem;
    }

    .profile-image {
        width: 100px;
        height: 100px;
    }

    .btn, .home-btn {
        font-size: 0.9rem;
        padding: 10px 16px;
    }

    .btn-container {
        gap: 10px;
    }
}

/* Dark Mode */
@media (prefers-color-scheme: dark) {
    body {
        background-color: var(--background-dark);
        color: var(--text-light);
    }

    .profile-container {
        background-color: rgba(52, 152, 219, 0.9);
        box-shadow: 0 4px 8px var(--shadow-dark);
    }

    .profile-container h1 {
        color: var(--text-light);
    }

    .profile-details p {
        background-color: #3e4c59;
        color: var(--text-light);
    }

    .profile-details p strong {
        color: var(--secondary-color);
    }

    .btn, .home-btn {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    }

    .btn:hover, .home-btn:hover {
        background: linear-gradient(135deg, #1e8449, var(--primary-color));
    }
}

/* Scrollbar Styling */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-thumb {
    background-color: var(--primary-color);
    border-radius: 10px;
}

::-webkit-scrollbar-track {
    background: #ecf0f1;
}

/* Advanced Input Fields */
.form-group input {
    width: 100%;
    padding: 12px;
    font-size: 1rem;
    border: 1px solid var(--input-border);
    border-radius: 8px;
    background-color: rgba(255, 255, 255, 0.8);
    box-shadow: 0 4px 8px var(--shadow-light);
    transition: all 0.3s ease;
}

.form-group input:focus {
    border-color: var(--primary-color);
    background-color: rgba(39, 174, 96, 0.1);
    box-shadow: 0 8px 16px rgba(39, 174, 96, 0.2);
}

/* SVG Icon Animations */
.icon {
    width: 30px;
    height: 30px;
    transition: transform 0.3s ease, fill 0.3s ease;
}

.icon:hover {
    transform: scale(1.2);
    fill: var(--primary-color);
}


    </style>
</head>
<body>
    <div class="profile-container">
        <h1>Profile</h1>
        
        <!-- Profile Image -->
        <img src="<?php echo !empty($user['profile_image']) ? htmlspecialchars($user['profile_image']) : 'images/profile.jpg'; ?>" 
             class="profile-image" 
             alt="Profile Image">

        <!-- Display user information -->
        <div class="profile-details">
            <p><strong>First Name:</strong> <?php echo htmlspecialchars($user['Firstname']); ?></p>
            <p><strong>Last Name:</strong> <?php echo htmlspecialchars($user['Lastname']); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
            <p><strong>Account Created At:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>
        </div>

        <!-- Buttons to Edit Profile, Reset Password, and Logout -->
        <div class="btn-container">
            <a href="edit_profile.php" class="btn">Edit Profile</a>
            <a href="resetpassword.php" class="btn">Reset Password</a> <!-- Added Reset Password Link -->
            <a href="logout.php" class="btn">Logout</a>
        </div>

        <!-- Home Button with Arrow -->
        <div class="home-btn-container">
            <a href="home.php" class="home-btn">← Home</a>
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
