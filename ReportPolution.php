<?php
include_once 'config.php';

$errors = [];
$successMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $report_date = trim($_POST['report_date'] ?? '');
    $report_time = trim($_POST['report_time'] ?? '');
    $picture = null;

    if ($name === '' || $surname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone_number === '' || $location === '' || $report_date === '' || $report_time === '') {
        $errors[] = 'Please complete all required fields with valid information.';
    }

    if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        $extension = strtolower(pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION));

        if ($_FILES['picture']['size'] > 5000000 || !in_array($extension, $allowedTypes) || !getimagesize($_FILES['picture']['tmp_name'])) {
            $errors[] = 'Please upload a valid JPG, PNG, or GIF image under 5MB.';
        } else {
            $picture = 'uploads/' . uniqid('report_', true) . '.' . $extension;
        }
    }

    if (empty($errors) && (!isset($connect) || !($connect instanceof PDO))) {
        $errors[] = 'Database is not configured, so this demo report cannot be saved.';
    }

    if (empty($errors) && $picture && !move_uploaded_file($_FILES['picture']['tmp_name'], $picture)) {
        $errors[] = 'The image could not be uploaded. Please try again.';
        $picture = null;
    }

    if (empty($errors)) {
        $stmt = $connect->prepare("INSERT INTO reports (name, surname, email, phone_number, picture, description, location, report_date, report_time) VALUES (:name, :surname, :email, :phone_number, :picture, :description, :location, :report_date, :report_time)");
        $stmt->execute([
            ':name' => $name,
            ':surname' => $surname,
            ':email' => $email,
            ':phone_number' => $phone_number,
            ':picture' => $picture,
            ':description' => $description,
            ':location' => $location,
            ':report_date' => $report_date,
            ':report_time' => $report_time,
        ]);
        $successMessage = 'Thank you. Your pollution report has been submitted for review.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Report Pollution - Ecocycle Solutions</title>
  <meta content="Report pollution incidents to EcoCycle Solutions with location, date, details, and optional photo evidence." name="description">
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

  <style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }

    .form-container {
        display: flex;
        justify-content: center;
        align-items: center;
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
        background: url('assets/img/reppol.jpg') no-repeat center center/cover;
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

    @media only screen and (max-width: 600px) {
      .form-image{
        display: none;
      }
    }
  </style>
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <a href="../SEEUHACK/index.php" class="logo d-flex align-items-center">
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

  <main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <div class="breadcrumbs">
      <div class="page-header d-flex align-items-center" style="background-image: url('assets/img/repbg.jpg');">
        <div class="container position-relative">
          <div class="row d-flex justify-content-center">
            <div class="col-lg-6 text-center">
              <h2>Report Pollution</h2>
              <p>Help us keep our environment clean by reporting pollution incidents using the form below.</p>
            </div>
          </div>
        </div>
      </div>
      <nav>
        <div class="container">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li>Report Pollution</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Breadcrumbs -->

    <div class="form-container h-100">
      <div class="form-card">
        <div class="form-image"></div>
        <div class="form-content">
          <h2>Report Pollution Form</h2>
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
              <?php foreach ($errors as $error): ?>
                <div><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <?php if ($successMessage !== ''): ?>
            <div class="alert alert-success" role="alert">
              <?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?>
            </div>
          <?php endif; ?>
          <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            <label for="name" class="sr-only">Name:</label>
            <input type="text" id="name" name="name" placeholder="Name" required>
            <label for="surname" class="sr-only">Surname:</label>
            <input type="text" id="surname" name="surname" placeholder="Surname" required>
            <label for="email" class="sr-only">Email:</label>
            <input type="email" id="email" name="email" placeholder="Email" required>
            <label for="phone_number" class="sr-only">Phone Number:</label>
            <input type="text" id="phone_number" name="phone_number" placeholder="Phone Number" required>
            <label for="picture" class="sr-only">Picture:</label>
            <input type="file" id="picture" name="picture">
            <label for="description" class="sr-only">Description:</label>
            <textarea id="description" name="description" rows="4" placeholder="Description"></textarea>
            <label for="location" class="sr-only">Location:</label>
            <select id="location" name="location" required>
              <option value="" disabled selected>Select City</option>
              <?php
              $cities = [
                "Skopje", "Bitola", "Kumanovo", "Prilep", "Tetovo", 
                "Veles", "Ohrid", "Gostivar", "Strumica", "Kavadarci", 
                "Kočani", "Kičevo", "Struga", "Radoviš", "Gevgelija", 
                "Debar", "Kriva Palanka", "Sveti Nikole", "Negotino", 
                "Delčevo", "Vinica", "Probištip", "Berovo", "Kratovo", 
                "Krusope"
              ];
              foreach ($cities as $city) {
                echo "<option value=\"$city\">$city</option>";
              }
              ?>
            </select>
            <label for="report_date" class="sr-only">Report Date:</label>
            <input type="date" id="report_date" name="report_date" required>
            <label for="report_time" class="sr-only">Report Time:</label>
            <input type="time" id="report_time" name="report_time" required>
            <input type="submit" value="Submit">
          </form>
        </div>
      </div>
    </div>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">

    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-info">
          <a href="index.php" class="logo d-flex align-items-center">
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
            <li><a href="index.php">Home</a></li>
            <li><a href="about.html">About us</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="pricing.html">Donate</a></li>
            <li><a href="contact.html">Contact</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-6 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#">Sustainable Solutions</a></li>
            <li><a href="#">Recycling Programs</a></li>
            <li><a href="#">Waste Management</a></li>
            <li><a href="#">Eco-friendly Products</a></li>
            <li><a href="#">Community Initiatives</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-12 footer-contact text-center text-md-start">
          <h4>Contact Us</h4>
          <p>
            123 Green Street <br>
            Eco City, EC1 1AA<br>
            United Kingdom <br><br>
            <strong>Phone:</strong> +44 1234 567890<br>
            <strong>Email:</strong> info@ecocycle.com<br>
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
        <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/ -->
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

  </footer><!-- End Footer -->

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
