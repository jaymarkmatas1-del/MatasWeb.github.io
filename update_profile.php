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

// Validate form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_SESSION['username'];
    $firstname = $_POST['firstname'] ?? '';
    $lastname = $_POST['lastname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    // Check if required fields are filled
    if (empty($firstname) || empty($lastname) || empty($email)) {
        die("Please fill in all required fields.");
    }

    // Get current profile image from the database
    $sql = "SELECT profile_image FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $current_profile_image = $user['profile_image'] ?? "uploads/default.png";
    $stmt->close();

    // Handle image upload
    $profile_image = $current_profile_image; // Default to existing image

    if (!empty($_FILES['profile_image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true); // Create directory if not exists
        }

        $imageFileType = strtolower(pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION));

        // Validate image file
        $check = getimagesize($_FILES["profile_image"]["tmp_name"]);
        if ($check === false) {
            die("Error: File is not an image.");
        }

        // Check file size (limit to 5MB)
        if ($_FILES["profile_image"]["size"] > 5000000) {
            die("Error: Your file is too large. Max 5MB.");
        }

        // Allow only certain file formats
        if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            die("Error: Only JPG, JPEG, PNG & GIF files are allowed.");
        }

        // Generate unique file name
        $new_filename = $target_dir . uniqid("img_", true) . "." . $imageFileType;

        // Move uploaded file
        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $new_filename)) {
            // Delete old image (except default)
            if ($current_profile_image !== "uploads/default.png" && file_exists($current_profile_image)) {
                unlink($current_profile_image);
            }
            $profile_image = $new_filename; // Set new image path
        } else {
            die("Error: Failed to upload the file.");
        }
    }

    // Update user data
    $sql = "UPDATE users SET Firstname=?, Lastname=?, email=?, phone=?, profile_image=? WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $firstname, $lastname, $email, $phone, $profile_image, $username);

    if ($stmt->execute()) {
        header("Location: profile.php?update=success");
        exit();
    } else {
        echo "Error updating profile: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>