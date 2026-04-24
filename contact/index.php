<?php
$pageTitle = 'Contact Us';
include_once('../head.php');
?>
<!-- Breadcrumbs -->
<div class="breadcrumbs overlay" style="background-image: url('<?= baseUrl('') ?>/img/about-us.jpeg');">
    <div class="container">
        <div class="bread-inner">
            <div class="row">
                <div class="col-12">
                    <h2>Contact Us</h2>
                    <ul class="bread-list">
                        <li><a href="<?= baseUrl('') ?>">Home</a></li>
                        <li><i class="icofont-simple-right"></i></li>
                        <li class="active">Contact Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Start Contact Us -->
<section class="contact-us section">
    <div class="container">
        <div class="inner">
            <div class="row">
                <div class="col-lg-6">
                    <div class="contact-us-left" style="background-image: url('<?= baseUrl('') ?>/img/map.png');">
                        <!--Start Google-map -->
                        <!-- <div id="myMap"></div> -->
                        <!--/End Google-map -->
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-us-form">
                        <h2>Let's move forward—together.</h2>
                        <p>LoadKaroo is your gateway to smarter logistics. Join the revolution and experience hassle-free transport with Pakistan’s leading road freight innovator.</p>
                        <!-- Form -->
                        <form class="form auto-hitter" method="POST" action="<?= baseUrl('submit') ?>">
                            <input type="hidden" name="form_name" value="contact_us">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" name="name" placeholder="Name *" required="">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" name="phone" placeholder="Phone *" required="">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="Email">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <textarea name="inquiry" placeholder="Your inquiry"></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group login-btn">
                                        <button class="btn" type="submit">Send</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!--/ End Form -->
                    </div>
                </div>
            </div>
        </div>
        <div class="contact-info">
            <div class="row">
                <!-- single-info -->
                <div class="col-lg-6 col-12 ">
                    <div class="single-info">
                        <i class="icofont icofont-ui-call"></i>
                        <div class="content">
                            <h3>+92 313 277 7686</h3>
                            <p>support@loadkaroo.com</p>
                        </div>
                    </div>
                </div>
                <!--/End single-info -->
                <!-- single-info -->
                <div class="col-lg-6 col-12 ">
                    <div class="single-info">
                        <i class="icofont-google-map"></i>
                        <div class="content">
                            <h3>Office# A-362, 17th Street, Khayaban-e-Jami</h3>
                            <p>Clifton, Karachi</p>
                        </div>
                    </div>
                </div>
                <!--/End single-info -->
            </div>
        </div>
    </div>
</section>
<!--/ End Contact Us -->
<?php include_once('../foot.php') ?>