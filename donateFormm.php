<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $surname = isset($_POST['surname']) ? trim($_POST['surname']) : '';
    $card_number = isset($_POST['card_number']) ? trim($_POST['card_number']) : '';
    $card_type = isset($_POST['card_type']) ? trim($_POST['card_type']) : '';
    $exp_date = isset($_POST['exp_date']) ? trim($_POST['exp_date']) : '';
    $cvv = isset($_POST['cvv']) ? trim($_POST['cvv']) : '';

    $errors = [];

    if (empty($name)) {
        $errors[] = "Name is required";
    }
    if (empty($surname)) {
        $errors[] = "Surname is required";
    }
    if (empty($card_number)) {
        $errors[] = "Card Number is required";
    }
    if (empty($card_type)) {
        $errors[] = "Card Type is required";
    }
    if (empty($exp_date)) {
        $errors[] = "Expiry Date is required";
    }
    if (empty($cvv)) {
        $errors[] = "CVV is required";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO donate (name, surname, card_number, card_type, exp_date, cvv) 
                VALUES (:name, :surname, :card_number, :card_type, :exp_date, :cvv)";
        $stmt = $connect->prepare($sql);
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':surname', $surname);
        $stmt->bindParam(':card_number', $card_number);
        $stmt->bindParam(':card_type', $card_type);
        $stmt->bindParam(':exp_date', $exp_date);
        $stmt->bindParam(':cvv', $cvv);

        if ($stmt->execute()) {
            $success_message = "Thank you for your donation!";
            echo '<script type="text/javascript">';
            echo 'alert("Thank you for your donation!");';
            echo '</script>';
        } else {
            $errors[] = "There was an error processing your donation.";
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
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">

    <style>
      body{
        height: 2100px;
        background-color: #12372A;
      }
.cardDonate {
    display: flex;
    max-width: 900px;
    width: 100%;
    margin: 0 auto;
    background: #fff;
    border-radius: 35px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.leftside {
    flex: 1;
    background: url('assets/img/reppol.jpg') no-repeat center center/cover;
}

.rightside {
    flex: 1;
    padding: 40px;
}

.rightside h2 {
    margin-bottom: 20px;
    font-size: 24px;
    font-weight: 600;
}

.rightside p {
    margin: 10px 0;
    font-weight: 500;
}

.inputbox {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 20px;
    box-sizing: border-box;
}

.expcvv {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.exp_date {
    margin-left: 10px;
}

.expcvv_text, .expcvv_text2 {
    flex: 1;
    margin-right: 0px;
}

.inputbox[type="date"], .inputbox[type="password"] {
    flex: 2;
}



.button {
    background: #436850;
    color: #fff;
    border: none;
    padding: 10px;
    cursor: pointer;
    transition: background 0.3s ease;
    width: 100%;
    border-radius: 20px;
}

.button:hover {
    background: #ADBC9F;
}

.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
}

.alert-success {
    background: #d4edda;
    color: #155724;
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
    transition: all 0.5s ease-in-out !important ;
} 
</style>
</head>
<body>

<!-- ======= Header ======= -->
<header id="header" class="header d-flex align-items-center fixed-top">
  <div class="container-fluid container-xl d-flex align-items-center justify-content-between">
    <a href="index.php" class="logo d-flex align-items-center">
      <h1>Ecocycle Solutions</h1>
    </a>
    <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
    <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>
    <nav id="navbar" class="navbar">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="services.html" class="active">Services</a></li>
        <li><a href="pricing.html">Donate</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a class="get-a-quote" href="volunteer.php" style="background-color: #12372A;border-radius: 25px 25px 25px 25px;">Become a Volunteer</a></li>
        <li><a href="AdminSignup.php"><i class="fa-solid fa-user-tie fa-2xl" style="color: #A1DD70;font-size:25px;"></i></a></li>
      </ul>
    </nav><!-- .navbar -->
  </div>
</header><!-- End Header -->

<div class="mainscreen" data-aos="fade-up" style="margin-top: 100px;">
    <div class="cardDonate">
    <div class="leftside">
        <!-- <img src="assets/img/tree.png" class="product" alt="Tree"> -->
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

        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <br><br>
            <h1></h1>
            <h2>Payment Information</h2>
            <input type="text" class="inputbox" name="name" placeholder="Name" required>
            <input type="text" class="inputbox" name="surname" placeholder="Surname" required>
            <input type="number" class="inputbox" name="card_number" id="card_number" placeholder="Card Number" required>
            <select class="inputbox" name="card_type" id="card_type" required>
                <option value="">--Select a Card Type--</option>
                <option value="Visa">Visa</option>
                <option value="RuPay">RuPay</option>
                <option value="MasterCard">MasterCard</option>
            </select>
            <p class="expcvv_text">Expiry</p>
            <div class="expcvv">
                <input type="date" class="inputbox" name="exp_date" id="exp_date" required> 
                <input type="password" class="inputbox" name="cvv" id="cvv" placeholder="CVV" required>
            </div>
            <button type="submit" class="button" onclick="return checkInputs()">Donate</button>
        </form>
    </div>
</div>

<a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>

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

        if (!isValid) {
            alert('Please fill in all the required fields.');
            return false;  // Prevent form submission
        } else {
            return true;  // Allow form submission
        }
    }
</script>

<!-- Template Main JS File -->
<script src="assets/js/main.js"></script>

</body>
</html>
