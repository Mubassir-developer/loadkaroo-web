<?php
$pageTitle = 'Transporter Signup';
include_once('../head.php');
?>
<!-- Breadcrumbs -->
<div class="breadcrumbs overlay" style="background-image: url('<?= baseUrl('') ?>/img/transporter-bg.jpg');">
    <div class="container">
        <div class="bread-inner">
            <div class="row">
                <div class="col-12">
                    <h2>Transporter Onboarding</h2>
                    <ul class="bread-list">
                        <li><a href="<?= baseUrl('') ?>">Home</a></li>
                        <li><i class="icofont-simple-right"></i></li>
                        <li class="active">Transporter Onboarding</li>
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
                <div class="col-lg-12">
                    <div class="contact-us-form">
                        <h2>Let's move forward—together.</h2>
                        <p>LoadKaroo is your gateway to smarter logistics. Join the revolution and experience hassle-free transport with Pakistan’s leading road freight innovator.</p>
                        <!-- Form -->
                        <form class="form auto-hitter" method="POST" action="<?= baseUrl('submit') ?>">
                            <input type="hidden" name="form_name" value="transporter_form">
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
                                        <select class="form-control" name="city" required>
                                            <option value="" selected disabled>City</option>
                                            <?php
                                            foreach (getCities() as $city) {
                                                echo "<option value='$city'>$city</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <select class="form-control" name="vehicle">
                                            <option value="" selected disabled>Vehicle</option>
                                            <option value="containerized">Containerized</option>
                                            <option value="flatbed">Flatbed</option>
                                            <option value="half-body">Half body</option>
                                            <option value="mazda">Mazda</option>
                                            <option value="shehzore ">Shehzore </option>
                                            <option value="pick-ups">Pick ups</option>
                                        </select>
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