<?php
session_start();
include ('db.php'); // Ensure db.php contains the correct database connection details

// Check if the user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php"); // Redirect to login page if not logged in
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $feature_type = $_POST['feature_type'];
    $user_name = $_POST['user_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO form_submissions (feature_type, user_name, email, phone, message) 
                            VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $feature_type, $user_name, $email, $phone, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Form submitted successfully!');</script>";
    } else {
        echo "Error: " . $stmt->error;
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

        <title>Barangay mambaling</title>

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

                    <a class="navbar-brand" href="home.php">
                        <strong><span>Barangay</span> Mambaling</strong>
                    </a>

                    <div class="d-lg-none">
                    <a href="profile.php" class="bi-person custom-icon me-3"></a>


                    </div>

                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav mx-auto">
                            <li class="nav-item">
                                <a class="nav-link active" href="home.php">Home</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="about.php">About us</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="faq.php">FAQs</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="contact.php">Contact</a>
                            </li>
                        </ul>

                        <div class="d-none d-lg-block">
                            <a href="profile.php" class="bi-person custom-icon me-3"></a>

                        </div>
                    </div>
                </div>
            </nav>

            <section class="slick-slideshow">   
                <div class="slick-custom">
                    <img src="images/slideshow/brgy.captoan.jpg" class="img-fluid" alt="">

                    <div class="slick-bottom">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-6 col-10">
                                    <h1 class="slick-title">Brgy.Captain</h1>

                                    <p class="lead text-white mt-lg-3 mb-lg-5">Capt. Roseller Salvador.</p>

                                    <a href="about.php" class="btn custom-btn">Learn more about us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slick-custom">
                    <img src="images/slideshow/logo.jpg" class="img-fluid" alt="">

                    <div class="slick-bottom">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-6 col-10">
                                    <h1 class="slick-title">Logo of mambaling</h1>

                                    <p class="lead text-white mt-lg-3 mb-lg-5">This logo show us that we proud mambalinganon</p>

                                    <a href="product.html" class="btn custom-btn">learn more about us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slick-custom">
                    <img src="images/slideshow/map.jpg" class="img-fluid" alt="">

                    <div class="slick-bottom">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-6 col-10">
                                    <h1 class="slick-title">Mambaling Map</h1>

                                    <p class="lead text-white mt-lg-3 mb-lg-5">To those dont know where the mambaling is</p>

                                    <a href="contact.html" class="btn custom-btn"></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <section class="about section-padding">
                <div class="container">
                    <div class="row">

                        <div class="col-12 text-center">
                            <h2 class="mb-5"><span>Medical</span> Center </h2>
                        </div>

                        <div class="col-lg-2 col-12 mt-auto mb-auto">
                            <ul class="nav nav-pills mb-5 mx-auto justify-content-center align-items-center" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Introduction</button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-youtube-tab" data-bs-toggle="pill" data-bs-target="#pills-youtube" type="button" role="tab" aria-controls="pills-youtube" aria-selected="true">How we work?</button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-skill-tab" data-bs-toggle="pill" data-bs-target="#pills-skill" type="button" role="tab" aria-controls="pills-skill" aria-selected="false">Capabilites</button>
                                </li>
                            </ul>
                        </div>

                        <div class="col-lg-10 col-12">
                            <div class="tab-content mt-2" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">

                                    <div class="row">
                                        <div class="col-lg-7 col-12">
                                            <img src="images/sk1.jpg" class="img-fluid" alt="">
                                        </div>

                                        <div class="col-lg-5 col-12">
                                            <div class="d-flex flex-column h-100 ms-lg-4 mt-lg-0 mt-5">
                                                <h4 class="mb-3"><span>Medical</span> <br>Center<span></span></h4>

                                                <p>
                                                    Mambaling Health Center in Barangay Mambaling, Cebu City, provides essential healthcare services such as medical consultations, immunizations, maternal and child health care, and health education.
                                                    Now, with the new online platform, users can <a href="sign-in.html">sign in</a> / <a href="sign-up.html">sign up</a> to schedule appointments for a variety of services.
                                                    Once logged in, users can:
                                                    <ul>
                                                        <li>Book consultations with healthcare professionals.</li>
                                                        <li>Schedule immunizations and routine check-ups.</li>
                                                        <li>Make appointments for maternal and child health services.</li>
                                                        <li>View available slots and choose a time that suits their schedule.</li>
                                                    </ul>
                                                    <span id="more-content" style="display:none;">
                                                        <!-- This is the additional content that will appear when clicked -->
                                                        The online system also provides reminders for upcoming appointments and the ability to reschedule if necessary. With the added convenience, users can better manage their health and avoid missed appointments.
                                                    </span>
                                                    <br>
                                                    <a href="javascript:void(0);" id="see-more" onclick="toggleContent()">See More</a>
                                                </p>

                                                <div class="mt-2 mt-lg-auto">
                                                    <a href="about.php" class="custom-link mb-2">
                                                        Learn more about us
                                                        <i class="bi-arrow-right ms-2"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="pills-youtube" role="tabpanel" aria-labelledby="pills-youtube-tab">

                                    <div class="row">
                                        <div class="col-lg-7 col-12">
                                            <div class="ratio ratio-16x9">
                                                <iframe src="images/CEBU _ MEDICAL MISSION _ MAMBALING CEBU.mp4" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                            </div>
                                        </div>

                                        <div class="col-lg-5 col-12">
                                            <div class="d-flex flex-column h-100 ms-lg-4 mt-lg-0 mt-5">
                                                <h4 class="mb-3">Medical Mission</h4>

                                                <p>medical mission, our goal is to provide essential healthcare to underserved communities, offering treatments,
                                                     consultations, and preventive care. We also work with local healthcare workers to ensure ongoing care and 
                                                     educate the community on health practices. It's a rewarding experience that highlights the importance of
                                                     accessible healthcare, compassion, and collective efforts in improving lives.</p>

                                                <div class="mt-2 mt-lg-auto">
                                                    <a href="contact.php" class="custom-link mb-2">
                                                        Work with us
                                                        <i class="bi-arrow-right ms-2"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="pills-skill" role="tabpanel" aria-labelledby="pills-skill-tab">
                                    <div class="row">
                                        <div class="col-lg-7 col-12">
                                            <img src="images/Medical.jpg" class="img-fluid" alt="">
                                        </div>

                                        <div class="col-lg-5 col-12">
                                            <div class="d-flex flex-column h-100 ms-lg-4 mt-lg-0 mt-5">
                                                <h4 class="mb-3">What can help you?</h4>

                                                <p>Over three years in business, We’ve had the chance on projects</p>

                                                <div class="skill-thumb mt-3">

                                                    <strong>Patient</strong>
                                                        <span class="float-end">92.15%</span>
                                                            <div class="progress">
                                                                <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100" style="width: 90%;"></div>
                                                            </div>

                                                    <strong>Medical Work</strong>
                                                        <span class="float-end">15%</span>
                                                            <div class="progress">
                                                                <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width: 70%;"></div>
                                                            </div>

                                                    <strong>Medicine</strong>
                                                        <span class="float-end">30%</span>
                                                            <div class="progress">
                                                                <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" style="width: 80%;"></div>
                                                            </div>

                                                </div>
                                                
                                                <div class="mt-2 mt-lg-auto">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <section class="front-product">
                <div class="container-fluid p-0">
                    <div class="row align-items-center">

                        <div class="col-lg-6 col-12">
                            <img src="images/slideshow/brgy.captoan.jpg" class="img-fluid" alt="">
                        </div>

                        <div class="col-lg-6 col-12">
                            <div class="px-5 py-5 py-lg-0">
                                
                                <h2 class="mb-4"><span>MAMBALING</span> brgy.Captian</h2>

                                <p class="lead mb-4">I want to encourage each and every one of you to take pride in our community and contribute to its growth. 
                                    Whether it's through staying healthy, supporting local initiatives, or helping a neighbor, every small effort counts. Together, 
                                    we can create a stronger, safer, and more vibrant Barangay. Let’s work hand-in-hand,
                                     inspire one another, and continue building a place where everyone can thrive. Mambaling, let's rise together!</p>

                                <a href="products.html" class="custom-link">
                                   
                                    <i class="bi-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <section class="featured-product section-padding">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="mb-5">Featured</h2>
            </div>

            <!-- Event -->
            <div class="col-lg-4 col-12 mb-3">
                <div class="product-thumb">
                    <a href="#eventModal" data-bs-toggle="modal">
                        <img src="images/product/event.jpg" class="img-fluid product-image" alt="Event">
                    </a>
                </div>
            </div>

            <!-- Fire Alert -->
            <div class="col-lg-4 col-12 mb-3">
                <div class="product-thumb">
                    <a href="#fireModal" data-bs-toggle="modal">
                        <img src="images/programs.jpg" class="img-fluid product-image" alt="Fire Alert">
                    </a>
                </div>
            </div>

            <!-- Medical Mission -->
            <div class="col-lg-4 col-12">
                <div class="product-thumb">
                    <a href="#medicalModal" data-bs-toggle="modal">
                        <img src="images/product/medical.jpg" class="img-fluid product-image" alt="Medical Mission">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Event Modal -->
<!-- Event Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header flex-column">
                <h3 class="modal-title" id="eventModalLabel">Event Registration</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Please fill out the form to register for the event.</p>
                <?php
                // Setting the program type as "Event"
                $feature_type = "Event";
                include 'form.php';
                ?>
            </div>
        </div>
    </div>
</div>


<!-- Fire Alert Modal -->
<!-- Fire Alert Modal -->
<div class="modal fade" id="fireModal" tabindex="-1" aria-labelledby="fireModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header flex-column">
                <h3 class="modal-title" id="fireModalLabel">Ayuda Program Registration</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Please register below to join the Ayuda program.</p>
                <?php
                // Setting the program type as "Fire Alert"
                $feature_type = "Fire Alert";
                include 'form.php';
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Medical Mission Modal -->
<div class="modal fade" id="medicalModal" tabindex="-1" aria-labelledby="medicalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header flex-column">
                <h3 class="modal-title" id="medicalModalLabel">Medical Mission Program Registration</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Please register below to join the Medical Mission program.</p>
                <?php
                // Setting the program type as "Medical Mission"
                $feature_type = "Medical Mission";
                include 'form.php';
                ?>
            </div>
        </div>
    </div>
</div>




        </main>

        <footer class="site-footer">
            <div class="container">
                <div class="row">

                    <div class="col-lg-3 col-10 me-auto mb-4">
                        <h4 class="text-white mb-3"><a href="home.php">Barangay</a> Mambaling</h4>
                        <p class="copyright-text text-muted mt-lg-5 mb-4 mb-lg-0">Copyright © 2025 <strong>Barangay Mambaling</strong></p>
                        <br>
                        <p class="copyright-text">Designed by <a href="https://www.facebook.com/ceccollegeregistrar/" target="_blank">It-Student Cebu Eastern College</a></p>
                    </div>

                    <div class="col-lg-5 col-8">
                        <h5 class="text-white mb-3">Sitemap</h5>

                        <ul class="footer-menu d-flex flex-wrap">
                            <li class="footer-menu-item"><a href="home.php" class="footer-menu-link">Home</a></li>

                            <li class="footer-menu-item"><a href="about.php" class="footer-menu-link">About us</a></li>

                            <li class="footer-menu-item"><a href="contact.php" class="footer-menu-link">Contact</a></li>

                            <li class="footer-menu-item"><a href="logout.php" class="logout-button">Logout</a></li>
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
    <script>
        function toggleContent() {
            var moreContent = document.getElementById("more-content");
            var seeMoreLink = document.getElementById("see-more");
            
            if (moreContent.style.display === "none") {
                moreContent.style.display = "inline";
                seeMoreLink.innerHTML = "See Less";
            } else {
                moreContent.style.display = "none";
                seeMoreLink.innerHTML = "See More";
            }
        }
    </script>
</html>

