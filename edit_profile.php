<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Database Connection
$conn = new mysqli("localhost", "root", "", "users");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user data
$username = $_SESSION['username'];
$sql = "SELECT * FROM users WHERE username=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;300;400;700;900&display=swap" rel="stylesheet">

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link rel="stylesheet" href="css/slick.css"/>

        <link href="css/tooplate-little-fashion.css" rel="stylesheet">
    <style>
      :root {
    --primary-color: #27ae60;  /* Rich Green */
    --secondary-color: #2ecc71; /* Lighter Green */
    --accent-color: #e74c3c; /* Red accents */
    --background-light: #f4f7fc; /* Light background */
    --background-dark: #34495e; /* Dark background */
    --text-light: #ecf0f1;  /* Light text */
    --text-dark: #333;  /* Dark text */
    --input-border: #ccc;
    --input-focus-color: #27ae60;
    --shadow-light: rgba(0, 0, 0, 0.1);
    --shadow-medium: rgba(0, 0, 0, 0.2);
    --shadow-dark: rgba(0, 0, 0, 0.3);
    --transition-duration: 0.3s;
}

/* Global Styles */
body {
    font-family: 'Arial', sans-serif;
    background-color: var(--background-light);
    color: var(--text-dark);
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    overflow-x: hidden;
}

/* Profile Container */
.profile-container {
    width: 90%;
    max-width: 500px;
    background-color: #fff;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 8px 24px var(--shadow-light), 0 16px 32px var(--shadow-medium);
    text-align: center;
    transition: transform var(--transition-duration), box-shadow var(--transition-duration), background-color var(--transition-duration);
}

.profile-container:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 36px var(--shadow-dark), 0 24px 48px var(--shadow-medium);
}

/* Profile Heading */
.profile-container h1 {
    color: var(--primary-color);
    font-size: 2.4rem;
    margin-bottom: 20px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    transition: color var(--transition-duration);
}

.profile-container h1:hover {
    color: var(--secondary-color);
}

/* Profile Image */
.profile-image {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    margin: 0 auto 25px;
    border: 4px solid var(--primary-color);
    cursor: pointer;
    transition: transform var(--transition-duration), box-shadow var(--transition-duration), filter var(--transition-duration);
}

.profile-image:hover {
    transform: scale(1.1);
    box-shadow: 0 12px 24px var(--shadow-medium);
    filter: brightness(1.1);
}

/* Cancel Image Button */
.cancel-image-btn {
    display: none;
    margin: 15px auto;
    background-color: var(--accent-color);
    color: white;
    padding: 12px 18px;
    font-size: 1rem;
    border-radius: 6px;
    cursor: pointer;
    border: none;
    transition: background-color var(--transition-duration), transform var(--transition-duration), box-shadow var(--transition-duration);
}

.cancel-image-btn:hover {
    background-color: darken(var(--accent-color), 15%);
    transform: scale(1.05);
    box-shadow: 0 6px 12px var(--shadow-medium);
}

/* Form Group */
.form-group {
    text-align: left;
    margin-bottom: 20px;
}

.form-group label {
    font-weight: bold;
    display: block;
    margin-bottom: 8px;
    color: var(--text-dark);
}

/* Input Fields */
.form-group input {
    width: 100%;
    padding: 14px 16px;
    font-size: 1.1rem;
    border: 2px solid var(--input-border);
    border-radius: 10px;
    background-color: #f9f9f9;
    box-sizing: border-box;
    transition: border-color var(--transition-duration), box-shadow var(--transition-duration), background-color var(--transition-duration), transform var(--transition-duration);
}

.form-group input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 8px rgba(39, 174, 96, 0.3);
    background-color: #f0f8f0;
    transform: translateY(-2px);
}

/* Buttons Container */
.buttons-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 25px;
    gap: 20px;
}

/* Button Styles */
.btn, .cancel-btn {
    padding: 12px;
    font-size: 1.1rem;
    border-radius: 10px;
    cursor: pointer;
    border: none;
    width: 100%;
    transition: background-color var(--transition-duration), transform var(--transition-duration), box-shadow var(--transition-duration);
}

.btn {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    box-shadow: 0 6px 16px var(--shadow-light);
}

.btn:hover {
    background: linear-gradient(135deg, #1e8449, var(--primary-color));
    transform: translateY(-4px);
    box-shadow: 0 12px 24px var(--shadow-medium);
}

.cancel-btn {
    background-color: var(--accent-color);
    color: white;
    box-shadow: 0 6px 16px var(--shadow-light);
}

.cancel-btn:hover {
    background-color: darken(var(--accent-color), 10%);
    transform: translateY(-4px);
    box-shadow: 0 12px 24px var(--shadow-medium);
}

/* Dark Mode Support */
@media (prefers-color-scheme: dark) {
    body {
        background-color: var(--background-dark);
        color: var(--text-light);
    }

    .profile-container {
        background-color: rgba(39, 174, 96, 0.9);
        box-shadow: 0 12px 36px var(--shadow-dark), 0 24px 48px var(--shadow-medium);
    }

    .profile-container h1 {
        color: var(--text-light);
    }

    .form-group input {
        background-color: rgba(255, 255, 255, 0.1);
        color: var(--text-light);
        border-color: var(--input-border);
    }

    .profile-image {
        border-color: var(--text-light);
    }

    .cancel-image-btn {
        background-color: var(--accent-color);
    }

    .btn, .cancel-btn {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    }

    .btn:hover, .cancel-btn:hover {
        background: linear-gradient(135deg, #1e8449, var(--primary-color));
    }
}

    </style>
</head>
<body>

    <div class="profile-container">
        <h1>Edit Profile</h1>

        <!-- Profile Image Upload -->
        <label for="profileImageInput">
            <img id="profileImagePreview"
                 src="<?php echo !empty($user['profile_image']) ? htmlspecialchars($user['profile_image']) : 'uploads/default.jpg'; ?>" 
                 class="profile-image"
                 alt="Profile Image">
        </label>

        <!-- Profile Edit Form -->
        <form action="update_profile.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="username" value="<?php echo htmlspecialchars($user['username']); ?>">
            
            <div class="form-group">
                <label>First Name:</label>
                <input type="text" name="firstname" value="<?php echo htmlspecialchars($user['Firstname']); ?>" required>
            </div>

            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" name="lastname" value="<?php echo htmlspecialchars($user['Lastname']); ?>" required>
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="form-group">
                <label>Phone:</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
            </div>

            <input type="file" id="profileImageInput" name="profile_image" accept="image/*" style="display: none;">
            
            <button type="button" id="cancelImage" class="cancel-image-btn">❌ Cancel</button>

            <button type="submit" class="btn">Update Profile</button>
        </form>

        <a href="profile.php" class="btn cancel-btn">Cancel</a>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const profileImageInput = document.getElementById("profileImageInput");
            const profileImagePreview = document.getElementById("profileImagePreview");
            const cancelImageBtn = document.getElementById("cancelImage");

            profileImagePreview.addEventListener("click", function () {
                profileImageInput.click();
            });

            profileImageInput.addEventListener("change", function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        profileImagePreview.src = e.target.result;
                        cancelImageBtn.style.display = "inline-block";
                    };
                    reader.readAsDataURL(file);
                }
            });

            cancelImageBtn.addEventListener("click", function () {
                profileImagePreview.src = "<?php echo !empty($user['profile_image']) ? htmlspecialchars($user['profile_image']) : 'uploads/default.jpg'; ?>";
                profileImageInput.value = "";
                cancelImageBtn.style.display = "none";
            });
        });
    </script>

</body>
</html>
