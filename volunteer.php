<?php
include_once 'config.php';

$errors = [];

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = trim($_POST['name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $profession = trim($_POST['profession'] ?? '');
    $quote = trim($_POST['quote'] ?? '');

    // File upload handling
    $targetDir = "uploads/";
    $originalName = $_FILES["image"]["name"] ?? '';
    $targetFile = '';
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if ($name === '' || $surname === '' || $profession === '' || $quote === '') {
        $errors[] = "Please complete every required field.";
        $uploadOk = 0;
    }

    // Check file size
    if (!isset($_FILES["image"]) || $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
        $errors[] = "Please upload a volunteer photo.";
        $uploadOk = 0;
    } elseif ($_FILES["image"]["size"] > 5000000) {
        $errors[] = "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    $allowedTypes = array('jpg', 'jpeg', 'png', 'gif');
    if (!in_array($imageFileType, $allowedTypes)) {
        $errors[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk && !getimagesize($_FILES["image"]["tmp_name"])) {
        $errors[] = "The uploaded file is not a valid image.";
        $uploadOk = 0;
    }

    if ($uploadOk && (!isset($connect) || !($connect instanceof PDO))) {
        $errors[] = "Database is not configured, so this demo submission cannot be saved.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        // Errors are shown in the form below.
    // if everything is ok, try to upload file
    } else {
        $targetFile = $targetDir . uniqid('volunteer_', true) . '.' . $imageFileType;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Insert data into the database
            $stmt = $connect->prepare("INSERT INTO volunteer (name, surname, profession, quote, image) VALUES (:name, :surname, :profession, :quote, :image)");
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':surname', $surname);
            $stmt->bindParam(':profession', $profession);
            $stmt->bindParam(':quote', $quote);
            $stmt->bindParam(':image', $targetFile); // Store the file path in the database

            // Execute the statement
            if ($stmt->execute()) {
                // Redirect to the specified URL
                header("Location: index.php");
                exit(); // Ensure no further code is executed after the redirect
            } else {
                $errors[] = "Error saving your volunteer profile.";
            }
        } else {
            $errors[] = "Sorry, there was an error uploading your file.";
        }
    }
}
?>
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
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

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
            height: 100vh;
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
        .form-content textarea {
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

        .get-a-quote{
  background-color: #12372A;
}
.get-a-quote:hover{
  background-color: #436850 !important;
  transition: all 0.5s ease-in-out !important ;
} 

    </style>


<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <a href="../SEEUHACK/index.php" class="logo d-flex align-items-center">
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
          <li><a href="bottle.php">Recycle</a></li>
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
              <h2>Volunteer</h2>
              <p>
Volunteers are the unsung heroes of our communities, dedicating their time, energy, and skills to make a positive impact without expecting anything in return. Their contributions are invaluable, spanning across various sectors such as healthcare, education, environmental conservation, and social services. Volunteers bring hope and support to those in need, foster a sense of community, and often drive significant social change. Their selfless acts not only improve the lives of others but also enrich their own, providing a sense of fulfillment and purpose. In a world that often feels fragmented, volunteers remind us of the power of kindness and collective action.</p>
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

    

<!DOCTYPE html>
<html>
<head>
    <title>Volunteer Form</title>
</head>
<body>
<div class="form-container" >
        <div class="form-card" style="border-radius: 35px;">
            <div class="form-image"></div>
            <div class="form-content">
                <h2>Volunteer Form</h2>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <div><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data">
                    <label for="name" class="sr-only">Name:</label>
                    <input type="text" id="name" name="name" placeholder="Name" required>
                    <label for="surname" class="sr-only">Surname:</label>
                    <input type="text" id="surname" name="surname" placeholder="Surname" required>
                    <label for="profession" class="sr-only">Profession:</label>
                    <input type="text" id="profession" name="profession" placeholder="Profession" required>
                    <label for="quote" class="sr-only">Quote:</label>
                    <textarea id="quote" name="quote" rows="4" required placeholder="Write your Quote"></textarea>
                    <label for="image" class="sr-only">Select image to upload:</label>
                    <input type="file" name="image" id="image" required>
                    <input type="submit" value="Submit" placeholder="Submit" name="submit">
                </form>
            </div>
        </div>
    </div>
</body>

</html>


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
