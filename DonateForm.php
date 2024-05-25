donate 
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

    if (empty($name) || empty($surname) || empty($card_number) || empty($card_type) || empty($exp_date) || empty($cvv)) {
        $errors[] = "Please fill in all the required fields.";
    } else {
        try {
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
        body {
    font-family: 'Poppins', sans-serif;
    background-color: #f8f9fa;
}

.cardDonate {
    display: flex;
    max-width: 900px;
    width: 100%;
    margin: 0 auto;
    background: #fff;
    border-radius: 10px;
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

.get-a-quote{
  background-color: #12372A;
}
.get-a-quote:hover{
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
<!-- End Header -->
    

    <div class="mainscreen" data-aos="fade-up">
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

        <form action="DonateForm.php" method="post">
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

            if (!isValid) {
                alert('Please fill in all the required fields.');
                return false;  // Prevent form submission
            } else {
                return true;  // Allow form submission
            }
        }
    </script>

    <script src="assets/js/donate.js"></script>
</body>
</html>
