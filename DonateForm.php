<?php
include 'config.php';

$errors = [];
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $card_number = $_POST['card_number'];
    $card_type = $_POST['card_type'];
    $exp_date = $_POST['exp_date'];
    $cvv = $_POST['cvv'];
    $identity = $_POST['identity'];

    if (empty($name) || empty($surname) || empty($card_number) || empty($card_type) || empty($exp_date) || empty($cvv) || empty($identity)) {
        $errors[] = "Please fill in all the required fields.";
    } else {
        try {
            $sql = "INSERT INTO donate (name, surname, card_number, card_type, exp_date, cvv, identity) 
                    VALUES (:name, :surname, :card_number, :card_type, :exp_date, :cvv, :identity)";
            $stmt = $connect->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':surname', $surname);
            $stmt->bindParam(':card_number', $card_number);
            $stmt->bindParam(':card_type', $card_type);
            $stmt->bindParam(':exp_date', $exp_date);
            $stmt->bindParam(':cvv', $cvv);
            $stmt->bindParam(':identity', $identity);

            if ($stmt->execute()) {
                $success_message = "Your Payment was successful";
            } else {
                $errors[] = "There was an error processing your donation.";
            }
        } catch (Exception $e) {
            $errors[] = "Something went wrong: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ecocycle Solutions</title>
    <link rel="stylesheet" href="assets/css/main.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link href="Eco Style (1).png" rel="icon">

    <style>
        header a {
            text-decoration: none !important;
        }
    </style>
</head>
<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header d-flex align-items-center fixed-top" style="background-color: #588157 !important; height: 70px; text-decoration: none !important;">
        <div class="container-fluid container-xl d-flex align-items-center justify-content-between">
            <a href="index.html" class="logo d-flex align-items-center">
                <h1>Ecocycle Solutions</h1>
            </a>
            <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
            <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>
            <nav id="navbar" class="navbar">
                <ul>
                    <li><a href="index.html" class="active">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="pricing.html">Donate</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a class="get-a-quote" href="get-a-quote.html">Feedback</a></li>
                </ul>
            </nav><!-- .navbar -->
        </div>
    </header><!-- End Header -->

    <div class="mainscreen" data-aos="fade-up">
        <div class="cardDonate">
            <div class="leftside">
                <img src="assets/img/tree.png" class="product" alt="Tree">
            </div>
            <div class="rightside">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo $error; ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success">
                        <p><?php echo $success_message; ?></p>
                    </div>
                <?php endif; ?>

                <form action="DonateForm.php" method="post">
                    <br><br>
                    <h1></h1>
                    <h2>Payment Information</h2>
                    <p>Name</p>
                    <input type="text" class="inputbox" name="name">
                    <p>Surname</p>
                    <input type="text" class="inputbox" name="surname">
                    <p>Card Number</p>
                    <input type="number" class="inputbox" name="card_number" id="card_number">
                    <p>Card Type</p>
                    <select class="inputbox" name="card_type" id="card_type">
                        <option value="">--Select a Card Type--</option>
                        <option value="Visa">Visa</option>
                        <option value="RuPay">RuPay</option>
                        <option value="MasterCard">MasterCard</option>
                    </select>
                    <div class="expcvv">
                        <p class="expcvv_text">Expiry</p>
                        <input type="date" class="inputbox" name="exp_date" id="exp_date">
                        <p class="expcvv_text2">CVV</p>
                        <input type="password" class="inputbox" name="cvv" id="cvv">
                    </div>
                    <button type="submit" class="button" onclick="return checkInputs()">CheckOut</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>

    <script>
        function checkInputs() {
            var inputs = document.getElementsByClassName('inputbox');
            var isValid = true;

            for (var i = 0; i < inputs.length; i++) {
                if (inputs[i].value.trim() === '') {
                    isValid = false;
                    break;
                }
            }

            var identity = document.getElementsByName('identity');
            var identityChecked = false;
            for (var i = 0; i < identity.length; i++) {
                if (identity[i].checked) {
                    identityChecked = true;
                    break;
                }
            }

            if (!isValid || !identityChecked) {
                alert('Please fill in all the required fields.');
                return false;  // Prevent form submission
            } else {
                alert('Your Payment was successful');
                return true;  // Allow form submission
            }
        }
    </script>

    <script src="assets/js/donate.js"></script>
</body>
</html>
