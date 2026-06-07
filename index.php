<?php
include_once 'config.php';

function e($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$volunteers = [];
if (isset($connect) && $connect instanceof PDO) {
  try {
    $stmt = $connect->query("SELECT * FROM volunteer ORDER BY id DESC LIMIT 6");
    $volunteers = $stmt->fetchAll();
  } catch (PDOException $e) {
    error_log('Unable to load volunteers: ' . $e->getMessage());
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>EcoCycle Solutions | Recycling, Reporting & Community Action</title>
  <meta content="EcoCycle Solutions is a portfolio-ready environmental platform for reporting pollution, supporting recycling, donations, and volunteer-led sustainability projects." name="description">
  <meta content="EcoCycle Solutions, recycling platform, pollution reporting, environmental volunteering, sustainability" name="keywords">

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

  <style>
   #main1 {
  text-align: center;
  padding: 100px 20px;
  background: url('mainPHoto1.jpg');
  background-repeat: no-repeat;
  background-size: cover;
  background-position: center;
  height: 100vh;
  color: #FBFADA !important;
  position: relative;
  display: grid;
  place-items: center;
}
#main1:before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, rgba(18, 55, 42, 0.88), rgba(18, 55, 42, 0.48));
}
#main1 > * {
  position: relative;
  z-index: 1;
}
#header ul li a, h1{
  color: #FBFADA !important;
}

#h1 {
  font-size: clamp(2.5rem, 7vw, 5.5rem);
  max-width: 900px;
  margin-bottom: 20px;
  color: #FBFADA;
  margin-top: 0;
  line-height: .95;
  letter-spacing: 0;
}

#p {
  font-size: clamp(1rem, 2vw, 1.25rem);
  margin-bottom: 40px;
  color: #FBFADA;
  max-width: 720px;
  margin-left: auto;
  margin-right: auto;
}

.email-signup {
  display: inline-block;
  position: relative;
}

.email-signup input {
  padding: 10px 15px;
  border-radius: 25px 0 0 25px;
  border: none;
  outline: none;
  font-size: 1em;
}

.email-signup button {
  background-color: #12372A;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 25px 25px 25px 25px;
  cursor: pointer;
  width: 180px;
  font-size: 1em;
  color: #FBFADA !important;
}

.email-signup button:hover{
  background-color: #436850;
  transition: all 0.5s ease-in-out;
}
.get-a-quote{
  background-color: #12372A;
}
.get-a-quote:hover{
  background-color: #436850 !important;
  transition: all 0.5s ease-in-out !important ;
} 
@media (max-width: 768px) {
  #main1 {
    height: auto;
    min-height: 92vh;
    padding: 150px 24px 80px;
  }
}
  </style>
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <a href="index.php" class="logo d-flex align-items-center" aria-label="EcoCycle Solutions home">
        <h1>Ecocycle Solutions</h1>
      </a>

      <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
      <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>
      <nav id="navbar" class="navbar">
      <ul>
    <li><a href="index.php" class="active">Home</a></li>
    <li><a href="services.html">Services</a></li>
    <li><a href="pricing.html">Donate</a></li>
    <li><a href="bottle.php">Recycle</a></li>
    <li><a class="get-a-quote" href="volunteer.php" style="background-color: #12372A;border-radius: 25px 25px 25px 25px;">Become a Volunteer</a></li>
    <li><a href="AdminSignup.php" aria-label="Admin login"><i class="fa-solid fa-user-tie fa-2xl" style="color: #A1DD70;font-size:25px;"></i></a></li>
</ul>
 </nav><!-- .navbar -->
 </div>
  </header><!-- End Header -->
  <!-- End Header -->


  <main id="main1">
        <h1 id="h1">Building Cleaner Cities With Community Action</h1>
        <p id="p">Report pollution, recycle plastic, support local sustainability projects, and join volunteers working toward healthier neighborhoods across North Macedonia.</p>
        <div class="email-signup">
            
        <a href="ReportPolution.php">
  <button>Report Pollution</button>
</a>

        </div>
    </main>
      </div>
    </div>
 

  <main id="main">
    

   

    <!-- ======= About Us Section ======= -->
    <section id="about" class="about pt-0">
      <div class="container" data-aos="fade-up">

        <div class="row gy-4">
          <div class="col-lg-6 position-relative align-self-start order-lg-last order-first mb-sm-1">
            <img src="assets/img/thumbnail.jpg" class="img-fluid" alt="Volunteers cleaning a natural area" style="border-radius: 25px 25px;">
            <a href="https://www.youtube.com/watch?v=Gv9EkUXPHBo" class="glightbox play-btn"></a>
          </div>
          <div class="col-lg-6 content order-last  order-lg-first mt-sm-0">
            <h3>About Us</h3>
            <p>
              At EcoCycle Solutions, we're passionate about pioneering sustainable solutions for a healthier planet. We understand the pressing need to address environmental challenges, and that's why we've dedicated ourselves to developing innovative technologies and strategies that pave the way for a cleaner, more sustainable world.
            </p>
          </div>
        </div>

      </div>
    </section><!-- End About Us Section -->

<!-- ======= Our Volunteer Section ======= -->
<section id="team" class="team pt-0">
    <div class="container" data-aos="fade-up">
        <div class="section-header">
            <span>Our Volunteers</span>
            <h2>Our Volunteers</h2>
        </div>
        <div class="row" data-aos="fade-up" data-aos-delay="100">
            <?php if (!empty($volunteers)): ?>
            <?php foreach ($volunteers as $volunteer): ?>
            <div class="col-lg-4 col-md-6 d-flex">
                <div class="member" style="border-radius: 25px 25px;">
                    <img src="<?php echo e($volunteer['image']); ?>" class="img-fluid w-100" alt="<?php echo e($volunteer['name'] . ' ' . $volunteer['surname']); ?>" style="border-radius: 25px 25px 0px 0px;">
                    <div class="member-content">
                        <h4><?php echo e($volunteer['name'] . ' ' . $volunteer['surname']); ?></h4>
                        <span><?php echo e($volunteer['profession']); ?></span>
                        <p><?php echo e($volunteer['quote']); ?></p>
                        <div class="social">
                            <a href="#" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
                            <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div><!-- End Team Member -->
            <?php endforeach; ?>
            <?php else: ?>
            <div class="col-12">
              <div class="eco-empty-state">
                <h3>Volunteer stories are ready to grow.</h3>
                <p>Connect the demo database or submit the volunteer form to feature community members here.</p>
                <a href="volunteer.php" class="btn btn-success">Become a Volunteer</a>
              </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- End Our Volunteer Section -->

    

   

   

    <!-- ======= Testimonials Section ======= -->
    <section id="testimonials" class="testimonials">
      <div class="container">

        <div class="slides-1 swiper" data-aos="fade-up">
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-1.jpg" class="testimonial-img" alt="">
                <h3>Saul Goodman</h3>
                <h4>Ceo &amp; Founder</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  Green Future's bamboo utensil set is top-notch! Their commitment to sustainability shines through in every product. A fantastic company making a real difference.
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
                <h3>Sara Wilsson</h3>
                <h4>Designer</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  Green Future is a beacon of hope in the fight against plastic pollution. Their dedication to sustainability is inspiring. Highly recommended!
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="">
                <h3>Jena Karlis</h3>
                <h4>Store Owner</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                    Thanks to Green Future, our business seamlessly transitioned to eco-friendly practices. Their expertise and support were invaluable. A game-changer for any company looking to make a positive impact.
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-4.jpg" class="testimonial-img" alt="">
                <h3>Matt Brandon</h3>
                <h4>Freelancer</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  Green Future's eco-friendly outdoor gear is a must-have for any nature lover. Quality products that let you enjoy the great outdoors guilt-free.
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-5.jpg" class="testimonial-img" alt="">
                <h3>John Larson</h3>
                <h4>Entrepreneur</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  Green Future's educational materials and eco-friendly school supplies make teaching kids about sustainability a breeze. An invaluable resource for parents and educators alike.
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>
    </section><!-- End Testimonials Section -->

    <!-- ======= Frequently Asked Questions Section ======= -->
    <section id="faq" class="faq">
      <div class="container" data-aos="fade-up">

        <div class="section-header">
          <span>Frequently Asked Questions</span>
          <h2>Frequently Asked Questions</h2>

        </div>

        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="200">
          <div class="col-lg-10">

            <div class="accordion accordion-flush" id="faqlist">

              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-content-1" style="border-radius: 25px 25px 0px 0px;">
                    What are the key benefits of transitioning to a green future?
                  </button>
                </h3>
                <div id="faq-content-1" class="accordion-collapse collapse" data-bs-parent="#faqlist">
                  <div class="accordion-body" style="border-radius: 0px 0px 25px 25px;">
                    Transitioning to a green future brings numerous benefits, including reduced carbon emissions leading to mitigated climate change, improved air and water quality, enhanced public health, and the creation of new green job opportunities in sustainable industries.
                  </div>
                </div>
              </div><!-- # Faq item-->

              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-content-2" style="border-radius: 25px 25px 0px 0px;">
                    How can individuals contribute to building a green future?
                  </button>
                </h3>
                <div id="faq-content-2" class="accordion-collapse collapse" data-bs-parent="#faqlist">
                  <div class="accordion-body" style="border-radius: 0px 0px 25px 25px;">
                    Individuals can contribute in various ways, such as adopting energy-efficient practices at home, using public transportation or cycling instead of driving, reducing waste by recycling and composting, supporting renewable energy initiatives, and advocating for sustainable policies in their communities.
                  </div>
                </div>
              </div><!-- # Faq item-->

              <div class="accordion-item">  
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-content-3" style="border-radius: 25px 25px 0px 0px;">
                    What are some innovative technologies driving the green future movement?
                  </button>
                </h3>
                <div id="faq-content-3" class="accordion-collapse collapse" data-bs-parent="#faqlist">
                  <div class="accordion-body" style="border-radius: 0px 0px 25px 25px;">
                    Several innovative technologies are driving the green future movement, including solar and wind energy technologies for renewable power generation, advancements in battery storage for storing renewable energy, electric vehicles for transportation, sustainable agriculture practices like vertical farming and hydroponics, and advancements in green building materials for eco-friendly construction.
                  </div>
                </div>
              </div><!-- # Faq item-->

              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-content-4" style="border-radius: 25px 25px 0px 0px;">
                    What role do governments play in shaping a green future?
                  </button>
                </h3>
                <div id="faq-content-4" class="accordion-collapse collapse" data-bs-parent="#faqlist">
                  <div class="accordion-body" style="border-radius: 0px 0px 25px 25px;">
                    Governments play a crucial role in shaping a green future by implementing policies and regulations that promote renewable energy adoption, incentivize sustainable practices in industries, invest in green infrastructure projects, and set emission reduction targets to combat climate change. Additionally, governments can foster international cooperation and agreements to address global environmental challenges.
                  </div>
                </div>
              </div><!-- # Faq item-->

              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-content-5" style="border-radius: 25px 25px 0px 0px;">
                    What are some challenges hindering the transition to a green future?
                  </button>
                </h3>
                <div id="faq-content-5" class="accordion-collapse collapse" data-bs-parent="#faqlist">
                  <div class="accordion-body" style="border-radius: 0px 0px 25px 25px;">
                    Despite the momentum towards a green future, several challenges remain, including the dependence on fossil fuels, resistance from vested interests in traditional industries, lack of sufficient investment in green technologies, inadequate infrastructure for renewable energy distribution, and socio-economic disparities that may hinder equitable access to green solutions. Overcoming these challenges requires concerted efforts from governments, businesses, and individuals worldwide.
                  </div>
                </div>
              </div><!-- # Faq item-->

            </div>

          </div>
        </div>

      </div>
    </section><!-- End Frequently Asked Questions Section -->

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer" style="background-color: #12372A;">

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
            <li><a href="#about">About us</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="ReportPolution.php">Report Pollution</a></li>
            <li><a href="volunteer.php">Volunteer</a></li>
          </ul>
        </div>
  
        <div class="col-lg-2 col-6 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="bottle.php">Recycling</a></li>
            <li><a href="services.html">CO2 Reduction</a></li>
            <li><a href="volunteer.php">Youth Programs</a></li>
          </ul>
        </div>
  
        <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
          <h4>Contact Us</h4>
          <p>
            Ilindenska 256 <br>
            Tetovo 22020<br>
            North Macedonia <br><br>
            <strong>Phone:</strong> +389 071-123-123<br>
            <strong>Email:</strong> hello@ecocyclesolutions.demo<br>
          </p>
  
        </div>
  
      </div>
    </div>
  
    <div class="container mt-4">
      <div class="copyright">
        &copy; Copyright <strong><span>Ecocycle Solutions</span></strong>. All Rights Reserved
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
  <script src="https://kit.fontawesome.com/d1559963c4.js" crossorigin="anonymous"></script>
</body>

</html>
