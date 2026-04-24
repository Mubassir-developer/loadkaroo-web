<?php include_once('general.php'); ?>
<!doctype html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <!-- <meta http-equiv="X-UA-Compatible" content="IE=edge"> -->
    <meta name="keywords" content="Goods transportation services, Reliable logistics provider, Affordable transport services, Nationwide cargo delivery services, Logistics solutions for businesses, Freight services for corporate companies, B2B goods transport services, Supply chain transportation across, Home goods moving services, Furniture transportation near me, Shifting services for home and office, Affordable household transport, Goods transport services Karachi, Freight and shifting services Lahore, Home and office transport Islamabad, Nationwide goods transportation, How to transport goods safely, Affordable movers for home and office furniture, Best logistics company for businesses, Shifting home goods quickly and safely, ">
    <meta name="description" content="LoadKaroo is a leading-edge road freight company, revolutionizing trucking across Pakistan through digital innovation. We are committed to delivering efficient, reliable, and cost-effective transportation services by leveraging advanced logistics solutions that eliminate waste and ensure timely delivery.">
    <!-- <meta name='copyright' content=''> -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

    <!-- Title -->
    <?php if (!empty($pageTitle)) { ?>
        <title>Load Karoo | <?= $pageTitle ?? '' ?></title>
    <?php } else { ?>
        <title>Load Karoo</title>
    <?php } ?>

    <!-- Favicon -->
    <link rel="icon" href="<?= baseUrl('') ?>img/fav.ico">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Poppins:200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap"
        rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= baseUrl('') ?>css/bootstrap.min.css">
    <!-- Nice Select CSS -->
    <!-- <link rel="stylesheet" href="<?= baseUrl('') ?>css/nice-select.css"> -->
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="<?= baseUrl('') ?>css/font-awesome.min.css">
    <!-- icofont CSS -->
    <link rel="stylesheet" href="<?= baseUrl('') ?>css/icofont.css">
    <!-- Slicknav -->
    <link rel="stylesheet" href="<?= baseUrl('') ?>css/slicknav.min.css">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="<?= baseUrl('') ?>css/owl-carousel.css">
    <!-- Datepicker CSS -->
    <link rel="stylesheet" href="<?= baseUrl('') ?>css/datepicker.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="<?= baseUrl('') ?>css/animate.min.css">
    <!-- Magnific Popup CSS -->
    <link rel="stylesheet" href="<?= baseUrl('') ?>css/magnific-popup.css">

    <!-- Medipro CSS -->
    <link rel="stylesheet" href="<?= baseUrl('') ?>css/normalize.css">
    <link rel="stylesheet" href="<?= baseUrl('') ?>style.css">
    <link rel="stylesheet" href="<?= baseUrl('') ?>css/responsive.css">

</head>


<body>
    <ul class="social-icons">
        <li><a target="_blank" href="https://www.linkedin.com/company/load-karoo"><i class="icofont-linkedin"></i></a></li>
        <li><a target="_blank" href="https://www.facebook.com/share/6KR8rtErZHNr9RNJ"><i class="icofont-facebook"></i></a></li>
        <li><a target="_blank" href="https://www.instagram.com/loadkaroo"><i class="icofont-instagram"></i></a></li>
        <li><a target="_blank" href="https://www.youtube.com/@LoadKaroo"><i class="icofont-youtube"></i></a></li>
    </ul>
    <div class="body-wrap">
        <!-- Preloader -->
        <div class="preloader">
            <div class="loader">
                <div class="loader-outter"></div>
                <div class="loader-inner"></div>

                <div class="indicator">
                    <img src="<?= baseUrl('') ?>img/icon-light.png" alt="">
                    <!-- <svg width="16px" height="12px">
                        <polyline id="back" points="1 6 4 6 6 11 10 1 12 6 15 6"></polyline>
                        <polyline id="front" points="1 6 4 6 6 11 10 1 12 6 15 6"></polyline>
                    </svg> -->
                </div>
            </div>
        </div>
        <!-- End Preloader -->
        <!-- Header Area -->
        <header class="header">
            <!-- Topbar -->
            <div class="topbar">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-5 col-12">
                            <!-- Contact -->
                            <ul class="top-link">
                                <li><a target="_blank" href="https://www.linkedin.com/company/load-karoo"><i class="icofont-linkedin"></i></a></li>
                                <li><a target="_blank" href="https://www.facebook.com/share/6KR8rtErZHNr9RNJ"><i class="icofont-facebook"></i></a></li>
                                <li><a target="_blank" href="https://www.instagram.com/loadkaroo"><i class="icofont-instagram"></i></a></li>
                                <li><a target="_blank" href="https://www.youtube.com/@LoadKaroo"><i class="icofont-youtube"></i></a></li>
                            </ul>
                            <!-- End Contact -->
                        </div>
                        <div class="col-lg-6 col-md-7 col-12">
                            <!-- Top Contact -->
                            <ul class="top-contact">
                                <li><i class="fa fa-whatsapp"></i>
                                    <a target="_blank" href="https://api.whatsapp.com/send?phone=923132777686">+92 313 277 7686</a>
                                </li>
                                <li><i class="fa fa-envelope"></i><a
                                        href="mailto:support@loadkaroo.com">support@loadkaroo.com</a></li>
                            </ul>
                            <!-- End Top Contact -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Topbar -->
            <!-- Header Inner -->
            <div class="header-inner">
                <div class="container">
                    <div class="inner">
                        <div class="row">
                            <div class="col-lg-2 col-md-3 col-12">
                                <!-- Start Logo -->
                                <div class="logo">
                                    <a href="<?= baseUrl('') ?>"><img src="<?= baseUrl('') ?>img/logo.png" alt="#"></a>
                                </div>
                                <!-- End Logo -->
                                <!-- Mobile Nav -->
                                <div class="mobile-nav"></div>
                                <!-- End Mobile Nav -->
                            </div>
                            <div class="col-lg-10 col-md-9 col-12">
                                <!-- Main Menu -->
                                <div class="main-menu">
                                    <nav class="navigation">
                                        <ul class="nav menu">
                                            <li><a href="<?= baseUrl('') ?>">Home </a></li>
                                            <li><a href="<?= baseUrl('') ?>about">About </a></li>
                                            <!-- <li><a href="#services">Services </a></li> -->
                                            <!-- <li><a href="#vehicles">Vehicles</a></li> -->
                                            <!-- <li><a href="#ourTeam">Team</a></li> -->
                                            <li><a href="<?= baseUrl('') ?>contact">Contact Us</a></li>
                                            <!-- <li class="divider"></li> -->
                                            <li><a href="<?= baseUrl('') ?>client">For Client</a></li>
                                            <li><a href="<?= baseUrl('') ?>transporter">For Transporter</a></li>
                                            
                                            <!-- <li><a href="#">Pages <i class="icofont-rounded-down"></i></a>
												<ul class="dropdown">
													<li><a href="404.html">404 Error</a></li>
												</ul>
											</li> 
										<li><a href="#">Blogs <i class="icofont-rounded-down"></i></a>
											<ul class="dropdown">
												<li><a href="blog-single.html">Blog Details</a></li>
											</ul>
										</li>-->
                                        </ul>
                                    </nav>
                                </div>
                                <!--/ End Main Menu -->
                            </div>
                            <!-- <div class="col-lg-4 col-12">
                                <div class="get-quote">
                                    <a href="https://api.whatsapp.com/send?phone=923132777686" class="btn">For Client</a>
                                    <a href="https://api.whatsapp.com/send?phone=923132777686" class="btn">For Transporter</a>
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
            <!--/ End Header Inner -->
        </header>
        <!-- End Header Area -->