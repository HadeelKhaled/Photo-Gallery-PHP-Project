<?php
require_once("conn.php");

$resultheader = mysqli_query($conn, "select * from header");
$rowheader = mysqli_fetch_assoc($resultheader); 

$resultHome = mysqli_query($conn, "select * from slider");
$rowHome = mysqli_fetch_assoc($resultHome); 

$resultAbout = mysqli_query($conn, "select * from about");
$rowAbout = mysqli_fetch_assoc($resultAbout); 

$resultFooter = mysqli_query($conn, "select * from footer_socailmedia");
$rowFooter = mysqli_fetch_assoc($resultFooter);

?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Photography HTML-5 Template </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

	<!-- CSS here -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/owl.carousel.min.css">
	<link rel="stylesheet" href="assets/css/slicknav.css">
	<link rel="stylesheet" href="assets/css/flaticon.css">
	<link rel="stylesheet" href="assets/css/animate.min.css">
	<link rel="stylesheet" href="assets/css/magnific-popup.css">
	<link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
	<link rel="stylesheet" href="assets/css/themify-icons.css">
	<link rel="stylesheet" href="assets/css/slick.css">
	<link rel="stylesheet" href="assets/css/nice-select.css">
	<link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/newStyle.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />
</head>

<body>
<!--? Preloader Start -->
<div id="preloader-active">
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="preloader-inner position-relative">
            <div class="preloader-circle"></div>
            <div class="preloader-img pere-text">
                <img src="assets/img/logo/loder.jpg" alt="">
            </div>
        </div>
    </div>
</div>

<!-- Preloader Start -->
<header>
    <!--? Header Start -->
    <div class="header-area header-transparent">
            <div class="main-header  header-sticky">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <!-- Logo -->
                        <audio id="myAudio">
                            <source src="assets/audio/light-rain-smooth-11608.mp3" type="audio/mp3">
                        </audio>
                        <div class="col-xl-2 col-lg-2 col-md-1">
                            <div class="logo">
                                <button onclick="pauseAudio()" type="button"><img src="assets/img/pause.png" alt=""></button> 
                                <a href="index.php"><img src="assets/img/logo/<?php echo $rowheader["website_logo"] ?? "" ?>" alt=""></a>
                                <button onclick="playAudio()" type="button"><img src="assets/img/play-button.png" alt=""></button>
                            </div>
                        </div>
                        <div class="col-xl-10 col-lg-10 col-md-10">
                            <div class="menu-main d-flex align-items-center justify-content-end">
                                <!-- Main-menu -->
                                <div class="main-menu f-right d-none d-lg-block">
                                    <nav> 
                                        <ul id="navigation">
                                            <li><a href="index.php">Home</a></li>
                                            <li><a href="about.php">About</a></li>
                                            <li><a href="gallery.php">Gallery</a></li>
                                            <li><a href="services.php">Services</a></li>
                                            <li><a href="contact.php">Contact</a></li>
                                        </ul>
                                    </nav>
                                </div>
                                <div class="header-right-btn f-right d-none d-lg-block ml-20">
                                    <a href="contact.php" class="btn header-btn">Contact now</a>
                                </div>
                            </div>
                        </div>   
                        <!-- Mobile Menu -->
                        <div class="col-12">
                            <div class="mobile_menu d-block d-lg-none"></div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    <!-- Header End -->
</header>
<main>
    <!--? slider Area Start-->
    <div class="slider-area ">
        <div class="slider-active">
            <!-- Single Slider -->
            <div class="single-slider slider-height d-flex align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-7 col-lg-7 col-md-8">
                            <div class="hero__caption">
                                <span data-animation="fadeInUp" data-delay=".4s"><?php echo $rowHome["title"] ?? "" ?></span>
                                <h1 data-animation="fadeInUp" data-delay=".6s"><?php echo $rowHome["sub_title"] ?? "" ?></h1>
                                <!-- Hero-btn -->
                                <div class="hero__btn">
                                    <a href="#under" class="btn hero-btn"  data-animation="fadeInLeft" data-delay=".8s">Watch Portfolio</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Hero Man Img -->
                <div class="hero-man">
                    <img src="assets/img/hero/hero_man1.png" alt="">
                </div>
            </div>
            <!-- Single Slider -->
            <div class="single-slider slider-height d-flex align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-7 col-lg-7 col-md-8">
                            <div class="hero__caption">
                                <span data-animation="fadeInUp" data-delay=".4s"><?php echo $rowHome["title"] ?? "" ?></span>
                                <h1 data-animation="fadeInUp" data-delay=".6s"><?php echo $rowHome["sub_title"] ?? "" ?></h1>
                                <!-- Hero-btn -->
                                <div class="hero__btn">
                                    <a href="industries.html" class="btn hero-btn"  data-animation="fadeInLeft" data-delay=".8s">Watch Portfolio</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Hero Man Img -->
                <div class="hero-man">
                    <img src="assets/img/hero/hero_man1.png" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- slider Area End-->
    <!--? About Area start -->
    <section class="about-area about1 section-padding30" id="under">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-xl-5 col-lg-6">
                    <div class="about-caption2 mb-50">
                        <h3>HOW WE MAKE USER EXPERIENCES</h3>
                        <div class="send-cv">
                            <a href="#"><?php echo $rowAbout["email"] ?? "" ?></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-5">
                    <div class="about-caption mb-50">
                        <h3><?php echo $rowAbout["about_statement"] ?? "" ?></h3>
                        <p class="pera1"><span>SALVADOR DALI</span> Digital Artisit</p>
                        <div class="experience">
                            <div class="year">
                                <span><?php echo $rowAbout["experience_year"] ?? "" ?></span>
                            </div>
                            <div class="year-details"><p>YEARS OF<br> DIGITAL EXPERIENCE</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--? Brand Shape  -->
        <div class="about-shape d-none d-xl-block">
            <img src="assets/img/gallery/about_shape.png" alt="">
        </div>
    </section>
    <!-- Services Area End -->
    <!--? Blog Ara Start -->
    <section class="home-blog-area section-padding30">
        <div class="container">
            <div class="row">
                <?php
              $result = mysqli_query($conn, "select * from services where id > 3");
                while ($row = mysqli_fetch_assoc($result)) {
                echo "
                <div class='col-xl-4 col-lg-4 col-md-6 col-sm-6'>
                <div class='single-team mb-30'>
                    <div class='team-img'>
                        <img src='assets/img/gallery/{$row['image']}' alt=''>
                    </div>
                    <div class='team-caption'>
                        <h3><a href='services.html'>{$row['title']}</a></h3>
                        <p>{$row['description']}</p>
                    </div>
                </div>
            </div>";
                }
                ?>
            </div>
        </div>
    </section>
    <!-- Services Ara End -->
    <!--? Gallery Area Start -->
    <section class="gallery-area">
        <div class="container-fluid p-0">
            <div class="row no-gutters">
            <?php
              $result = mysqli_query($conn, "select * from gallery where id < 7");
                while ($row = mysqli_fetch_assoc($result)) {
                echo "
                <div class='col-xl-4 col-lg-4 col-md-6 col-sm-6'>
                <div class='gallery-box'>
                    <div class='single-gallery'>
                        <div class='gallery-img' style='background-image: url(assets/img/gallery/{$row['image']});'></div>
                        <div class='cap-icon'>
                            <a href='assets/img/gallery/{$row['image']}' class='ti-fullscreen img-pop-up'></a>
                        </div>
                        <div class='g-caption'>
                            <h4>{$row['title']}</h4>
                            <p>{$row['description']}</p>
                        </div>
                    </div>
                    </div>
                </div>
                ";
                }
                ?>
            </div>
        </div>
    </section>
    <!-- Gallery Area End -->
    <!--? Brand Area Start -->
    <section class="brand-area pb-bottom section-padding30">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!-- Section Tittle -->
                    <div class="section-tittle mb-30">
                        <h2>Take a look <br>at our achivment</h2>
                        <p>Excepteur sint occaecat cupidatat. irure dolor in.</p>
                    </div>
                </div>
                <?php
                $result = mysqli_query($conn, "select * from achivment");
                while ($row = mysqli_fetch_assoc($result)) {
                echo "
                <div class='col-lg-3 col-md-4 col-sm-6'>
                <div class='single-brand text-center mb-30'>
                    <img src='assets/img/gallery/{$row['image']}' alt=''>
                    <p>{$row['title']}</p>
                    <p>{$row['date']}</p>
                </div>
                </div>
                ";
                }
                ?>
            </div>
        </div>
        <!--? Brand Shape  -->
        <div class="brand-shape d-none d-lg-block">
            <img src="assets/img/gallery/brand_shape.png" alt="">
        </div>
    </section>
    <!-- Brand Area End -->  
    <!--? Testimonial Start -->
    <div class="testimonial-area testimonial-padding">
        <div class="container ">
            <div class="row d-flex justify-content-center">
                <div class="swiper mySwiper col-xl-11 col-lg-11 col-md-9">
                    <div class="swiper-wrapper">
                        <!-- Single Testimonial -->
                        <?php
                        $result = mysqli_query($conn, "select * from client");
                        while ($row = mysqli_fetch_assoc($result)) {
                        echo "
                        <div class=' swiper-slide'>
                        <!-- Testimonial Content -->
                        <div class='testimonial-caption '>
                            <div class='testimonial-top-cap'>
                                <img src='assets/img/gallery/testimonial.png' alt=''>
                                <p>{$row['description']}</p>
                            </div>
                            <!-- founder -->
                            <div class='testimonial-founder d-flex align-items-center justify-content-center'>
                                <div class='founder-img'>
                                    <img src='assets/img/gallery/{$row['image']}' alt=''>
                                </div>
                                <div class='founder-text'>
                                    <span>{$row['name']}</span>
                                    <p>{$row['major']}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                        ";
                        }
                        ?>
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->
</main>
    <footer>
    <!--? Footer Start-->
    <div class="footer-area footer-bg">
        <div class="container">
            <div class="footer-top footer-padding">
                <div class="row d-flex justify-content-between">
                    <div class="col-xl-4 col-lg-4 col-md-5 col-sm-6">
                        <div class="single-footer-caption mb-50">
                            <!-- logo -->
                            <div class="footer-logo">
                                <a href="index.html"><img src="assets/img/logo/logo2_footer.png" alt=""></a>
                            </div>
                            <div class="footer-tittle">
                                <div class="footer-pera">
                                    <p class="info1">Grabbing the concsumer’s attention isn’t enough you have to keep that attention for at least a.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-5 col-sm-6">
                        <div class="single-footer-caption mb-50">
                            <div class="footer-tittle">
                                <h4>Navigation</h4>
                                <ul>
                                    <li><a href="#">Home</a></li>
                                    <li><a href="#">Events</a></li>
                                    <li><a href="#">Testimonial</a></li>
                                    <li><a href="#">Categories</a></li>
                                    <li><a href="#">Contacts</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-xl-9 col-lg-8">
                        <div class="footer-copy-right">
                            <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
    Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="fa fa-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4">
                        <!-- Footer Social -->
                        <div class="footer-social f-right">
                            <span>Follow Us</span>
                            <a href="<?php echo $rowFooter["twitter"] ?? "" ?>"><i class="fab fa-twitter"></i></a>
                            <a href="<?php echo $rowFooter["facebook"] ?? "" ?>"><i class="fab fa-facebook-f"></i></a>
                            <a href="<?php echo $rowFooter["instagram"] ?? "" ?>"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End-->
    </footer>
<!-- Scroll Up -->
<div id="back-top" >
    <a title="Go to Top" href="#"> <i class="fas fa-level-up-alt"></i></a>
</div>
    <!-- JS here -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <!-- Jquery, Popper, Bootstrap -->
    <script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="./assets/js/popper.min.js"></script>
    <script src="./assets/js/bootstrap.min.js"></script>
    <!-- Jquery Mobile Menu -->
    <script src="./assets/js/jquery.slicknav.min.js"></script>

    <!-- Jquery Slick , Owl-Carousel Plugins -->
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>
    <!-- One Page, Animated-HeadLin -->
    <script src="./assets/js/wow.min.js"></script>
    <script src="./assets/js/animated.headline.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>

    <!-- Nice-select, sticky -->
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>
    
    <!-- contact js -->
    <script src="./assets/js/contact.js"></script>
    <script src="./assets/js/jquery.form.js"></script>
    <script src="./assets/js/jquery.validate.min.js"></script>
    <script src="./assets/js/mail-script.js"></script>
    <script src="./assets/js/jquery.ajaxchimp.min.js"></script>
    
    <!-- Jquery Plugins, main Jquery -->	
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
          slidesPerView: 1,
          spaceBetween: 30,
          loop: true,
          pagination: {
            el: ".swiper-pagination",
            clickable: true,
          },
          navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
          },
        });
    </script>
    <script>
var x = document.getElementById("myAudio"); 

function playAudio() { 
  x.play(); 
} 

function pauseAudio() { 
  x.pause(); 
} 
</script>
</body>
</html>