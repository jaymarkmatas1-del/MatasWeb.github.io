<?php
// Database connection
$host = "localhost";
$user = "root"; // Replace with your DB username
$password = ""; // No password required for connection
$dbname = "users"; // Replace with your DB name

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize the submission message
$submissionMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    // Prepare and execute query
    $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        $submissionMessage = "Message sent successfully!";
    } else {
        $submissionMessage = "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>





<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="description" content="">
        <meta name="author" content="">

        <title>Barangay Mambaling</title>

        <!-- CSS FILES -->
        <link rel="preconnect" href="https://fonts.googleapis.com">

        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;300;400;700;900&display=swap" rel="stylesheet">

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link rel="stylesheet" href="css/slick.css"/>

        <link href="css/tooplate-little-fashion.css" rel="stylesheet">
        
<!--

Tooplate 2127 Little Fashion

https://www.tooplate.com/view/2127-little-fashion

-->
    </head>
    
    <body>

        <section class="preloader">
            <div class="spinner">
                <span class="sk-inner-circle"></span>
            </div>
        </section>
    
        <main>

            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <a class="navbar-brand" href="index.php">
                        <strong><span>Barangay</span> Mambaling</strong>
                    </a>

                    <div class="d-lg-none">
                    <a href="login.php" class="">Sign in</a>
                            <a href="" class="">/</a>
                            <a href="register.php" class="">sign up</a>
                    </div>

                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav mx-auto">
                        <ul class="navbar-nav mx-auto">
                            <li class="nav-item">
                                <a class="nav-link " href="index.php">Home</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="bout.php">About us</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="faqs.php">FAQs</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link active" href="contacts.php">Contact</a>
                            </li>

                            <li>
                                <a class="nav-link "> &nbsp; &nbsp; &nbsp; &nbsp;</a>
                            </li>
                            
                        </ul>

                        <div class="d-none d-lg-block">
                        <a href="login.php" class="">Sign in</a>
                            <a href="" class="">/</a>
                            <a href="register.php" class="">sign up</a>
                        </div>
                    </div>
                </div>
            </nav>

            <header class="site-header section-padding-img site-header-image">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-10 col-12 header-info">
                            <h1>
                                <span class="d-block text-primary">Get in Touch with</span>
                                <span class="d-block text-dark">Barangay <br>Mambaling</span>
                            </h1>
                        </div>
                    </div>
                </div>

                <img src="images/images1.jpg" class="header-image img-fluid" alt="">
            </header>

            <section class="contact section-padding">
                <div class="container">
                    <div class="row">
                        
                        <div class="col-lg-6 col-12">
                            <h2 class="mb-4">Let's <span>begin</span></h2>

                            <?php if (!empty($submissionMessage)) { echo "<div class='alert alert-info'>$submissionMessage</div>"; } ?>

<form class="contact-form me-lg-5 pe-lg-3" action="" method="POST" role="form">
    <div class="form-floating">
        <input type="text" name="name" id="name" class="form-control" placeholder="Full name" required>
        <label for="name">Full name</label>
    </div>

    <div class="form-floating my-4">
        <input type="email" name="email" id="email" class="form-control" placeholder="Email address" required>
        <label for="email">Email address</label>
    </div>
    
    <div class="form-floating my-4">
        <input type="text" name="subject" id="subject" class="form-control" placeholder="Subject" required>
        <label for="subject">Subject</label>
    </div>

    <div class="form-floating mb-4">
        <textarea id="message" name="message" class="form-control" placeholder="Leave a comment here" required style="height: 160px"></textarea>
        <label for="message">Tell us about the Barangay Mambaling</label>
    </div>

    <div class="col-lg-5 col-6">
        <button type="submit" class="form-control">Send</button>
    </div>
</form>

                        </div>

                        <div class="col-lg-6 col-12 mt-5 ms-auto">
                            <div class="row">
                            <div class="col-6 border-end contact-info">
                        <h6 class="mb-3">Barangay Mambaling - New Business Inquiries</h6>

                                <a href="mailto:business@barangaymambaling.com" class="custom-link">
                                                business@barangaymambaling.com
                                        <i class="bi-arrow-right ms-2"></i>
                                 </a>
                        </div>

                            <div class="col-6 contact-info">
                                <h6 class="mb-3">Barangay Mambaling - Main Office</h6>

                        <a href="mailto:office@barangaymambaling.com" class="custom-link">
                                     office@barangaymambaling.com
                                 <i class="bi-arrow-right ms-2"></i>
                         </a>
                        </div>


                                <div class="col-6 border-top border-end contact-info">
                                    <h6 class="mb-3">Our Office</h6>

                                    <p class="text-muted">7VRG+RJ3, Ma. Gochan St, Cebu City, 6000 Cebu</p>
                                </div>

                                <div class="col-6 border-top contact-info">
                                    <h6 class="mb-3">Our Socials</h6>

                                    <ul class="social-icon">

                                    <li><a href="https://www.youtube.com/watch?v=6nUhO1uQwWE" class="social-icon-link bi-youtube"></a></li>

                                    <li><a href="https://www.facebook.com/p/Office-of-the-Mambaling-Brgy-Captain-61554676195215/" class="social-icon-link bi-facebook"></a></li>

                                    <li><a href="https://www.instagram.com/explore/locations/1027023935/mambaling-barangay-hall/" class="social-icon-link bi-instagram"></a></li>

                                    <li><a href="https://x.com/cebudailynews/status/1875747561123791115" class="social-icon-link bi-twitter"></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <div class="container">
                <div class="row">

                    <div class="col-lg-3 col-10 me-auto mb-4">
                        <h4 class="text-white mb-3"><a href="index.php">Barangay</a> Mambaling</h4>
                        <p class="copyright-text text-muted mt-lg-5 mb-4 mb-lg-0">Copyright © 2025 <strong>Barangay Mambaling</strong></p>
                        <br>
                        <p class="copyright-text">Designed by <a href="https://www.facebook.com/ceccollegeregistrar/" target="_blank">It-Student Cebu Eastern College</a></p>
                    </div>

                    <div class="col-lg-5 col-8">
                        <h5 class="text-white mb-3">Sitemap</h5>

                        <ul class="footer-menu d-flex flex-wrap">
                        
                            <li class="footer-menu-item"><a href="index.php" class="footer-menu-link">Home</a></li>

                            <li class="footer-menu-item"><a href="bout.php" class="footer-menu-link">About us</a></li>

                            <li class="footer-menu-item"><a href="faqs.php" class="footer-menu-link">FAQs</a></li>

                            <li class="footer-menu-item"><a href="contacts.php" class="footer-menu-link">Contact</a></li>

                        </ul>
                    </div>

                    <div class="col-lg-3 col-4">
                        <h5 class="text-white mb-3">Social</h5>

                        <ul class="social-icon">

                            <li><a href="https://www.youtube.com/watch?v=6nUhO1uQwWE" class="social-icon-link bi-youtube"></a></li>

                            <li><a href="https://www.facebook.com/p/Office-of-the-Mambaling-Brgy-Captain-61554676195215/" class="social-icon-link bi-facebook"></a></li>

                            <li><a href="https://www.instagram.com/explore/locations/1027023935/mambaling-barangay-hall/" class="social-icon-link bi-instagram"></a></li>

                            <li><a href="https://x.com/cebudailynews/status/1875747561123791115" class="social-icon-link bi-twitter"></a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </footer>


        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/Headroom.js"></script>
        <script src="js/jQuery.headroom.js"></script>
        <script src="js/slick.min.js"></script>
        <script src="js/custom.js"></script>
    </body>
</html>