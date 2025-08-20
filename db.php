<?php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASSWORD', '');
     define('DB_NAME', 'users');
   try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
   }catch(Error $e) {
    echo "An error occurred.<br>";
    echo "Message: ". $e -> getMessage() . ".<br>";
    echo "The System is busy, please try again later";
   }

   $DBHost = "localhost";
   $DBUsername = "root";
   $DBPassword = "";
   $DBName = "users";

   $db = new mysqli($DBHost, $DBUsername, $DBPassword, $DBName);

   if ($db->connect_error) {
    $error_message = "Connection failed: " . $db->connect_error;
} else {
    $success_message = "The Database has successfully connected.";
    $message_visible = true; // Set to true to show the success message
}
?>