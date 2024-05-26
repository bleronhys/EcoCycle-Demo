<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Ecocycle Solutions</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="Eco Style (1).png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Logis
  * Template URL: https://bootstrapmade.com/logis-bootstrap-logistics-website-template/
  * Updated: Mar 17 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>
<style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .form-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 110vh;
            padding: 20px;
        }

        .form-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            display: flex;
        }

        .form-content {
            padding: 40px;
            flex: 1;
        }

        .form-image {
            flex: 1;
            background: url('assets/img/volunteerbg.jpeg') no-repeat center center/cover;
        }

        .form-content h2 {
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: 600;
        }

        .form-content label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .form-content input,
        .form-content textarea,
        .form-content select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 20px;
        }

        .form-content input[type="submit"] {
            background: #436850;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .form-content input[type="submit"]:hover {
            background: #ADBC9F;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }

        .get-a-quote {
            background-color: #12372A;
        }

        .get-a-quote:hover {
            background-color: #436850 !important;
            transition: all 0.5s ease-in-out !important;
        }

    </style>


<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <a href="index.php" class="logo d-flex align-items-center">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <h1>Ecocycle Solutions</h1>
      </a>

      <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
      <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>
      <nav id="navbar" class="navbar">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="services.html">Services</a></li>
          <li><a href="pricing.html">Donate</a></li>
          <li><a href="contact.html">Contact</a></li>
          <li><a class="get-a-quote" href="volunteer.php" style="background-color: #12372A;border-radius: 25px 25px 25px 25px;">Become a Volunteer</a></li>
          <li><a href="AdminSignup.php"><i class="fa-solid fa-user-tie fa-2xl" style="color: #A1DD70;font-size:25px;"></i></a></li>
        </ul>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->
  <!-- End Header -->

  <main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <div class="breadcrumbs">
      <div class="page-header d-flex align-items-center" style="background-image: url('assets/img/get\ a\ quote\ bg.jpg');">
        <div class="container position-relative">
          <div class="row d-flex justify-content-center">
            <div class="col-lg-6 text-center">
              <h2>Feedback</h2>
              <p>In our feedback section, we value your thoughts and opinions. Your feedback is integral to our continuous improvement and ensures that we deliver the best possible experience to our customers. Whether you have suggestions for improvement, praise for our services, or any concerns to address, we welcome them all.</p>
            </div>
          </div>
        </div>
      </div>
      <nav>
        <div class="container">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li>Feedback</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Breadcrumbs -->

    <?php
    // Include config file
    require_once 'config.php';

    // Define variables and initialize with empty values
    $name = $surname = $email = $bottle_type = $bottle_size = $num_bottles = "";
    $name_err = $surname_err = $email_err = "";

    // Processing form data when form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Validate name
        if (empty(trim($_POST["name"]))) {
            $name_err = "Please enter your name.";
        } else {
            $name = trim($_POST["name"]);
        }

        // Validate surname
        if (empty(trim($_POST["surname"]))) {
            $surname_err = "Please enter your surname.";
        } else {
            $surname = trim($_POST["surname"]);
        }

        // Validate email
        if (empty(trim($_POST["email"]))) {
            $email_err = "Please enter your email.";
        } else {
            $email = trim($_POST["email"]);
        }

        // Check input errors before inserting into database
        if (empty($name_err) && empty($surname_err) && empty($email_err)) {
            // Prepare an insert statement
            $sql = "INSERT INTO bottles (Name, Surname, Email, Bottle_Type, Bottle_Size, Number_of_Bottles, Earnings) 
                    VALUES (:name, :surname, :email, :bottle_type, :bottle_size, :num_bottles, :earnings)";

            if ($stmt = $connect->prepare($sql)) {
                // Bind variables to the prepared statement as parameters
                $stmt->bindParam(":name", $param_name);
                $stmt->bindParam(":surname", $param_surname);
                $stmt->bindParam(":email", $param_email);
                $stmt->bindParam(":bottle_type", $param_bottle_type);
                $stmt->bindParam(":bottle_size", $param_bottle_size);
                $stmt->bindParam(":num_bottles", $param_num_bottles);
                $stmt->bindParam(":earnings", $param_earnings);

                // Set parameters
                $param_name = $name;
                $param_surname = $surname;
                $param_email = $email;
                $param_bottle_type = $_POST["bottle_type"];
                $param_bottle_size = $_POST["bottle_size"];
                $param_num_bottles = $_POST["num_bottles"];

                // Calculate earnings
                $price_per_bottle = 0.5;
                $param_earnings = $param_num_bottles * $price_per_bottle;

                // Attempt to execute the prepared statement
                if ($stmt->execute()) {
                    // Redirect to thank you page
                    header("location: thank_you.php");
                    exit();
                } else {
                    echo "Something went wrong. Please try again later.";
                }

                // Close statement
                unset($stmt);
            }
        }

        // Close connection
        unset($connect);
    }
    ?>

    <div class="form-container" >
        <div class="form-card" style="border-radius: 35px;">
            <div class="form-content">
                <h2>Bottle Addition Form</h2>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group <?php echo (!empty($name_err)) ? 'has-error' : ''; ?>">
                        <label></label>
                        <input type="text" name="name" class="form-control" required placeholder="Name" value="<?php echo $name; ?>">
                        <span class="help-block"><?php echo $name_err; ?></span>
                    </div>
                    <div class="form-group <?php echo (!empty($surname_err)) ? 'has-error' : ''; ?>">
                        <label></label>
                        <input type="text" name="surname" placeholder="Surname" required class="form-control" value="<?php echo $surname; ?>">
                        <span class="help-block"><?php echo $surname_err; ?></span>
                    </div>
                    <div class="form-group <?php echo (!empty($email_err)) ? 'has-error' : ''; ?>">
                        <label></label>
                        <input type="email" name="email" placeholder="Email" required class="form-control" value="<?php echo $email; ?>">
                        <span class="help-block"><?php echo $email_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label>Bottle Type</label>
                        <select name="bottle_type" class="form-control" required>
                            <option value="Plastic">Plastic</option>
                            <option value="Glass">Glass</option>
                            <option value="Metal">Metal</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Bottle Size</label>
                        <select name="bottle_size" class="form-control" required>
                            <option value="Small">Small</option>
                            <option value="Medium">Medium</option>
                            <option value="Large">Large</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Number of Bottle</label>
                        <input type="number" name="num_bottles" required class="form-control" value="<?php echo $num_bottles; ?>">
                    </div>
                    <div class="form-group">
                        <input type="submit" required class="btn btn-primary" value="Submit">
                    </div>
                </form>
            </div>
            <div class="form-image"></div>
        </div>
    </div>
  </main><!-- End #main -->

 <!-- ======= Footer ======= -->
 <footer id="footer" class="footer" style="background-color: #12372A;">

<div class="container">
  <div class="row gy-4">
    <div class="col-lg-5 col-md-12 footer-info">
      <a href="index.html" class="logo d-flex align-items-center">
        <span>Ecocycle Solutions</span>
      </a>
      <p>EcoCycle Solutions is your trusted partner in sustainable living. Our platform is dedicated to providing innovative eco-friendly solutions that empower individuals and communities to make positive environmental changes.</p>
      <div class="social-links d-flex mt-4">
        <a href="https://twitter.com/?lang=en" class="twitter"><i class="bi bi-twitter"></i></a>
        <a href="https://www.facebook.com/" class="facebook"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/" class="instagram"><i class="bi bi-instagram"></i></a>
        <a href="https://mk.linkedin.com/" class="linkedin"><i class="bi bi-linkedin"></i></a>
      </div>
    </div>

    <div class="col-lg-2 col-6 footer-links">
      <h4>Useful Links</h4>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About us</a></li>
        <li><a href="#">Services</a></li>
        <li><a href="#">Terms of service</a></li>
        <li><a href="#">Privacy policy</a></li>
      </ul>
    </div>

    <div class="col-lg-2 col-6 footer-links">
      <h4>Our Services</h4>
      <ul>
        <li><a href="#">Recycling</a></li>
        <li><a href="#">CO2 Reduction</a></li>
        <li><a href="#">Youth</a></li>
      </ul>
    </div>

    <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
      <h4>Contact Us</h4>
      <p>
        Ilindenska 256 <br>
        Tetovo 22020<br>
        North Macedonia <br><br>
        <strong>Phone:</strong> +389 071-123-123<br>
        <strong>Email:</strong> info@example.com<br>
      </p>

    </div>

  </div>
</div>

<div class="container mt-4">
  <div class="copyright">
    &copy; Copyright <strong><span>Ecocycle Solutions</span></strong>. All Rights Reserved
  </div>
  <div class="credits">
    <!-- All the links in the footer should remain intact. -->
    <!-- You can delete the links only if you purchased the pro version. -->
    <!-- Licensing information: https://bootstrapmade.com/license/ -->
    <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/logis-bootstrap-logistics-website-template/ -->
  </div>
</div>

</footer><!-- End Footer -->
<!-- End Footer -->

  <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>
