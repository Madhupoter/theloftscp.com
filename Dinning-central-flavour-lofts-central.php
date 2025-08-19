<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>The Loft @ Central Point</title>
    <meta property="og:image" content="https://e9ds.com/Beta/LOFT_2/assets/images/logo.svg">
    <!-- Stylesheets -->
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <!-- Responsive File -->
    <link href="assets/css/responsive.css" rel="stylesheet">
    <!-- Color File -->
    <link href="assets/css/color.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;800&family=Roboto:wght@400;700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">

    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
    <link rel="icon" href="assets/images/favicon.png" type="image/x-icon">

    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
    <!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>

<body class="bg-white">



<?php include 'header.php' ?>

    <!--Search Popup-->
    <div id="search-popup" class="search-popup">
        <div class="close-search theme-btn"><i class="far fa-times"></i></div>
        <div class="popup-inner">
            <div class="overlay-layer"></div>
            <div class="search-form">
                <form method="post" action="index.php">
                    <div class="form-group">
                        <fieldset>
                            <input type="search" class="form-control" name="search-input" value=""
                                placeholder="Search Here" required>
                            <input type="submit" value="Search Now!" class="theme-btn">
                        </fieldset>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <section class="loft-dinning-banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="loft-banner-text">
                        <h1>DINNING</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="dinning-loft">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 d-flex align-items-center ">
                    <div class="dinning-loft-inside">
                        <img src="assets/images/Dinning/Restaurant-couple.png" alt="" class="img-fluid">
                        <img src="assets/images/Dinning/Restaurant-plant.png" alt="" class="img-fluid">
                    </div>
                </div>

                <div class="col-lg-5">
                    <h5 class=""> Savor the epitome of culinary excellence at Central Flavors, the in-house multi-cuisine restaurant, where gastronomic delights from around the globe await your discerning palate.</h5>
                    <p>Step into a world of culinary indulgence as you enter our elegantly appointed restaurant, where a symphony of flavours, aromas, and textures awaits. Our talented team of chefs, renowned for their mastery of diverse cuisines, artfully curates a menu that celebrates the rich tapestry of global culinary traditions, ensuring an unforgettable dining experience for every guest.</p>
                </div> 
            </div>
            <br>
            <div class="row"> 
                <div class="col-lg-1"></div>
                <div class="col-lg-4">
                    <img src="assets/images/Central-Flavors-logo.png" alt="" class="img-fluid">
                </div>
                <div class="col-lg-2"></div>

                <div class="col-lg-5 d-flex align-items-center">
                    <div class="d-flex gap-3">
                        <div class="link-btn"><a href="#" class="theme-btn btn-style-one"><span>Food Menu</span></a></div>
                        <div class="link-btn text-center"><a href=" " class="theme-btn btn-style-two bg-dark text-white"><span> Book Your Table </span></a></div>
                    </div>
                </div> 
            </div>
        </div>
    </section>

        <section class="dinning-loft-3">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p>Experience the art of gastronomy redefined at Lofts CP in-house multi-cuisine restaurant, where every meal is a celebration of flavour, creativity, and culinary craftsmanship. Join us as we embark on a culinary journey across continents, inviting you to explore the world one bite at a time.</p>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-lg-3">
                        <img src="assets/images/Dinning/dinning-1.png" alt="" class="img-fluid">
                    </div>
                    <div class="col-lg-3">
                        <img src="assets/images/Dinning/dinning-2.png" alt="" class="img-fluid">
                    </div>
                    <div class="col-lg-3">
                        <img src="assets/images/Dinning/dinning-3.png" alt="" class="img-fluid">
                    </div>
                    <div class="col-lg-3">
                        <img src="assets/images/Dinning/dinning-4.png" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </section>


    <section class="overflow-hidden ">
        <div id="carouselExampleIndicators" class="carousel slide">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                    aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="assets/images/Dinning/food-table-1.png" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <p>From tantalizing Indian delicacies bursting with spices and aromatics to exquisite continental creations that marry innovation with tradition, our multi-cuisine restaurant  offers a culinary journey like no other. Our menu is designed to transport your taste buds to distant lands with every bite.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="assets/images/Dinning/food-table-2.png" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <p>
                            As you embark on your culinary odyssey, allow our attentive staff to guide you through our extensive selection of wines and spirits, carefully curated to complement and enhance the flavours of your meal. From crisp whites to robust reds, our sommeliers are on hand to elevate your dining experience with their expert recommendations and impeccable service
                        </p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="assets/images/Dinning/food-table-3.png" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <p>
                           Immerse yourself in the elegant ambiance of our restaurant, where understated luxury meets warm hospitality, creating the perfect setting for intimate dinners, celebratory gatherings, and everything in between. Whether you're dining with loved ones, entertaining business associates, or simply seeking a moment of culinary indulgence, our multi-cuisine restaurant Central Flavors promises to delight and inspire with every dish.
                        </p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            </div>
    </section>





    
         <section class="you-video overflow-hidden pt-0">
            <img src="assets/images/youtube.png" alt="" class="img-fluid">
         </section>
        <!--footer section  -->
        <footer class="main-footer" style="background-color: #0e1720;">
            <div class="auto-container">
                <div class="text-center">
                    <h2 class="gal-sec-title">Photo Gallery</h2>
                </div>
                <div class="footer-gallery">
                    <div class="row">
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="image gallery-overlay">
                                <div class="inner-box">
                                    <img src="assets/images/100.png" alt="">
                                    <div class="overlay-box">
                                        <div class="overlay-inner">
                                            <div class="content">
                                                <a href="assets/images/100.png" class="lightbox-image link"
                                                    data-fancybox="gallery"><span class="icon fas fa-eye"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="image gallery-overlay">
                                <div class="inner-box">
                                    <img src="assets/images/101.png" alt="">
                                    <div class="overlay-box">
                                        <div class="overlay-inner">
                                            <div class="content">
                                                <a href="assets/images/101.png" class="lightbox-image link"
                                                    data-fancybox="gallery"><span class="icon fas fa-eye"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="image gallery-overlay">
                                <div class="inner-box">
                                    <img src="assets/images/102.png" alt="">
                                    <div class="overlay-box">
                                        <div class="overlay-inner">
                                            <div class="content">
                                                <a href="assets/images/102.png" class="lightbox-image link"
                                                    data-fancybox="gallery"><span class="icon fas fa-eye"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="image gallery-overlay">
                                <div class="inner-box">
                                    <img src="assets/images/103.png" alt="">
                                    <div class="overlay-box">
                                        <div class="overlay-inner">
                                            <div class="content">
                                                <a href="assets/images/103.png" class="lightbox-image link"
                                                    data-fancybox="gallery"><span class="icon fas fa-eye"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="image gallery-overlay">
                                <div class="inner-box">
                                    <img src="assets/images/104.png" alt="">
                                    <div class="overlay-box">
                                        <div class="overlay-inner">
                                            <div class="content">
                                                <a href="assets/images/104.png" class="lightbox-image link"
                                                    data-fancybox="gallery"><span class="icon fas fa-eye"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="image gallery-overlay">
                                <div class="inner-box">
                                    <img src="assets/images/104.png" alt="">
                                    <div class="overlay-box">
                                        <div class="overlay-inner">
                                            <div class="content">
                                                <a href="assets/images/resource/popup-image.jpg" class="lightbox-image link"
                                                    data-fancybox="gallery"><span class="icon fas fa-eye"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Widgets Section-->
                <div class="widgets-section">
                    <div class="row clearfix">
                        <!--Column-->
                        <div class="column col-lg-4">
                            <div class="widget contact-widget">
                                <div class="image"><a href="#"><img style="height: 100px;"
                                            src="assets/images/Luxe-Lodges-logo.png" alt=""></a></div>
                                <p class="text">"Lofts @ Central Point by Luxe Lodges" is not just a business hotel;
                                    it's an experience designed for discerning
                                    travelers seeking a perfect blend of sophistication, convenience, and personalized
                                    service</p>
                                <div class="link-btn"><a href="restaurant.php" class="theme-btn btn-style-two"><span>Read
                                            more</span></a></div>
                            </div>
                        </div>
        
                        <!--Column-->
                        <div class="column col-lg-3">
                            <div class="widget links-widget">
                                <h3 class="widget-title">Quick Links</h3>
                                <div class="widget-content">
                                    <ul>
                                        <li><a href="index.php">HOME</a></li>
                                        <li><a href="Overview-lofts-central.php">OVERVIEW</a></li>
                                        <li><a href="Guest-Rooms-lofts-central.php">GUEST ROOMS</a></li>
                                        <li><a href="Dinning-central-flavour-lofts-central.php">HIGHLIGHTS</a></li>
                                        <li><a href="Local-Area-At-lofts-central.php">LOCAL AREA</a></li>
                                        <li><a href="#">360° DESIGN</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
        
                        <!--Column-->
                        <div class="column col-lg-5">
                            <div class="widget newsletter-widget">
                                <h3 class="widget-title">Sign up for our newsletter to receive <br> special offers, news
                                    and events.</h3>
                                <div class="widget-content">
                                    <div class="newsletter-form">
                                        <form class="ajax-sub-form" method="post">
                                            <div class="form-group">
                                                <input type="email" placeholder="Enter your email address"
                                                    id="subscription-email">
                                                <button type="submit" class="theme-btn"><i class="fas fa-arrow-right"></i>
                                                </button>
                                                <label class="subscription-label" for="subscription-email"></label>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="footer-meet mb-2">
                                    <h6 class="fw-bold fs-5">Address: </h6>
                                    <div class="">
                                        <p class="text m-0">Akshya Nagar 1st Block 1st Cross, <br>
                                            Rammurthy nagar,
                                            Bangalore-560016</p>
        
                                        <a class=" " style="text-decoration: underline;"
                                            href="https://maps.app.goo.gl/T1VhKQAs68jiTcJv8" target="_blank">Locate
                                            Us</a>
                                    </div>
                                </div>
                                <div class="footer-meet">
                                    <h6 class="fw-bold fs-5">Tel: </h6>
                                    <p class="text">+91 9857 7356 77</p>
                                </div>
                                <div class="footer-meet">
                                    <h6 class="fw-bold fs-5">E-mail: </h6>
                                    <p class="text">info@theloftcp.com</p>
        
                                </div>
        
                                <div class="footer-meet">
        
                                    <h6 class="fw-bold fs-5">Follow Us :</h6>
                                    <!--                                     
                                            <div class="social-buttons"> 
                                                <a href="http://www.facebook.com" target="blank" class="social-margin">
                                                    <div class="social-icon facebook">
                                                        <i class="fa-brands fa-facebook-f"></i>
                                                    </div>
                                                </a> 
                                                <a href="http://linkedin.com/" class="social-margin" target="blank">
                                                    <div class="social-icon linkedin">
                                                        <i class="fa-brands fa-linkedin-in"></i>
                                                    </div>
                                                </a> 
                                                <a href="http://youtube.com/" target="blank" class="social-margin">
                                                    <div class="social-icon youtube">
                                                        <i class="fa-brands fa-youtube"></i>
                                                    </div>
                                                </a> 
                                                <a href="http://twitter.com/" target="blank" class="social-margin">
                                                    <div class="social-icon twitter">
                                                        <i class="fa-brands fa-x-twitter"></i>
                                                    </div>
                                                </a>
                                                <a href="http://instagram.com/" target="blank" class="social-margin">
                                                    <div class="social-icon instagram">
                                                        <i class="fa-brands fa-instagram"></i>
                                                    </div>
                                                </a>
                                            </div> -->
                                    <div class="media text-center">
                                        <a class="me-2" href="#"><i class="fa-brands fa-facebook-f"></i></a>
                                        <a class="me-2" href="#"><i class="fa-brands fa-instagram"></i></a>
                                        <a class="me-2" href="#"><i class="fa-brands fa-x-twitter"></i></a>
                                        <a class="me-2" href="#"><i class="fa-brands fa-linkedin"></i></a>
                                        <a href="#"><i class="fa-brands fa-youtube"></i></a>
                                    </div>
                                </div>
                            </div>
        
        
                        </div>
                    </div>
                </div>
            </div>
        
            <div class="auto-container">
                <div class="boder-bottom-four"></div>
            </div>
        
        
            <div class="copy-right">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="policies">
                                <a href="">Privacy Policy </a> | <a href=""> Refund Policy </a> | <a href=""> Terms &
                                    Conditions</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="text-center">
                                <p class=" ">Copyright ©
                                    <script>document.write(new Date().getFullYear());</script> THE LOFT All rights
                                    reserved.Designed
                                    by <a href="https://enternine.com/">E9DS</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        
        </footer>


    <!--End pagewrapper-->

    <!--Scroll to top-->
    <div class="scroll-to-top scroll-to-target" data-target="html"><span class="fas fa-arrow-up"></span></div>

    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.fancybox.js"></script>
    <script src="assets/js/isotope.js"></script>
    <script src="assets/js/owl.js"></script>
    <script src="assets/js/appear.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/scrollbar.js"></script>
    <script src="assets/js/TweenMax.min.js"></script>
    <script src="assets/js/swiper.min.js"></script>
    <script src="assets/js/jquery.ajaxchimp.min.js"></script>
    <script src="assets/js/parallax-scroll.js"></script>
    <script src="assets/js/jquery-ui-1.9.2.custom.min.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/script.js"></script>


</body>

</html>