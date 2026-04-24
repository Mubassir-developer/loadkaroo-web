<?php
$pageTitle = 'About Us';
include_once('../head.php');
?>
<!-- Breadcrumbs -->
<div class="breadcrumbs overlay" style="background-image: url('<?= baseUrl('') ?>/img/about-us.jpeg');">
    <div class="container">
        <div class="bread-inner">
            <div class="row">
                <div class="col-12">
                    <h2>About Us</h2>
                    <p>LoadKaroo is a leading-edge road freight company, revolutionizing trucking across Pakistan through digital innovation. We are committed to delivering efficient, reliable, and cost-effective transportation services by leveraging advanced logistics solutions that eliminate waste and ensure timely delivery.</p>
                    <!-- <ul class="bread-list">
                        <li><a href="<?= baseUrl('') ?>">Home</a></li>
                        <li><i class="icofont-simple-right"></i></li>
                        <li class="active">About Us</li>
                    </ul> -->
                </div>
            </div>
        </div>
    </div>
</div>

<section class="Feautes section about">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-12">
                <!-- Start Single features -->
                <div class="single-features">
                    <div class="signle-icon">
                        <i>
                            <figure>
                                <svg enable-background="new 0 0 32 32" version="1.1" viewBox="0 0 32 32" xml:space="preserve">
                                    <g id="visual_identities_eye">
                                        <g id="market_watch">
                                            <g>
                                                <path d="M16,26.02c-9.119,0-14.698-9.35-14.932-9.747l-0.147-0.252l0.146-0.252C1.298,15.371,6.817,6.02,16,6.02     s14.702,9.352,14.933,9.749l0.146,0.252l-0.147,0.252C30.698,16.67,25.119,26.02,16,26.02z M2.088,16.019     C3.042,17.501,8.263,25.02,16,25.02c7.748,0,12.959-7.518,13.912-9.001C28.966,14.535,23.791,7.02,16,7.02     C8.209,7.02,3.034,14.534,2.088,16.019z" />
                                            </g>
                                            <g>
                                                <path d="M16,20.52c-2.481,0-4.5-2.019-4.5-4.5c0-0.77,0.199-1.529,0.574-2.199     c0.135-0.243,0.439-0.327,0.681-0.192c0.241,0.136,0.327,0.44,0.191,0.681C12.654,14.83,12.5,15.421,12.5,16.02     c0,1.93,1.57,3.5,3.5,3.5s3.5-1.57,3.5-3.5s-1.57-3.5-3.5-3.5c-0.607,0-1.206,0.158-1.731,0.457     c-0.241,0.134-0.546,0.052-0.682-0.188c-0.137-0.239-0.053-0.545,0.187-0.682c0.675-0.385,1.445-0.588,2.226-0.588     c2.481,0,4.5,2.019,4.5,4.5S18.481,20.52,16,20.52z" />
                                            </g>
                                            <path d="M16,24.02c-4.411,0-8-3.589-8-8c0-1.735,0.547-3.388,1.583-4.776c0.165-0.222,0.479-0.267,0.7-0.103    c0.221,0.165,0.267,0.479,0.102,0.7C9.479,13.056,9,14.501,9,16.02c0,3.859,3.14,7,7,7s7-3.141,7-7s-3.14-7-7-7    c-1.529,0-2.981,0.484-4.2,1.399c-0.219,0.169-0.534,0.121-0.7-0.099c-0.166-0.221-0.121-0.534,0.1-0.7    C12.593,8.573,14.252,8.02,16,8.02c4.411,0,8,3.589,8,8S20.411,24.02,16,24.02z" />
                                            <g>
                                                <path d="M19.43,26.619c-0.035,0-0.07,0.004-0.105,0.011c-0.27,0.058-0.442,0.323-0.384,0.594l0.626,2.935     c0.057,0.27,0.324,0.437,0.593,0.385c0.27-0.058,0.442-0.323,0.384-0.594l-0.626-2.935C19.868,26.78,19.661,26.619,19.43,26.619z     " />
                                                <path d="M22.709,25.554c-0.068,0-0.137,0.014-0.203,0.043c-0.252,0.113-0.366,0.408-0.253,0.661l1.223,2.74     c0.113,0.251,0.409,0.365,0.66,0.253c0.252-0.113,0.366-0.408,0.253-0.661l-1.223-2.74     C23.083,25.664,22.901,25.554,22.709,25.554z" />
                                                <path d="M25.697,23.829c-0.102,0-0.205,0.031-0.293,0.096c-0.224,0.162-0.273,0.476-0.11,0.698l1.766,2.427     c0.162,0.224,0.475,0.272,0.698,0.11c0.224-0.162,0.273-0.476,0.11-0.698l-1.766-2.427C26.004,23.9,25.852,23.829,25.697,23.829z     " />
                                                <path d="M28.261,21.521c-0.137,0-0.273,0.056-0.372,0.166c-0.185,0.205-0.168,0.521,0.037,0.706l2.231,2.007     c0.205,0.186,0.521,0.169,0.706-0.038c0.185-0.205,0.168-0.521-0.037-0.706l-2.231-2.007C28.5,21.563,28.38,21.521,28.261,21.521     z" />
                                                <path d="M3.738,21.521c-0.12,0-0.239,0.042-0.334,0.129l-2.229,2.009c-0.206,0.185-0.222,0.501-0.037,0.706     s0.502,0.223,0.706,0.036l2.229-2.009c0.206-0.185,0.222-0.501,0.037-0.706C4.011,21.576,3.875,21.521,3.738,21.521z" />
                                                <path d="M6.302,23.829c-0.155,0-0.307,0.071-0.405,0.206l-1.763,2.428c-0.162,0.224-0.112,0.536,0.111,0.698     c0.225,0.163,0.536,0.113,0.699-0.11l1.763-2.428c0.162-0.224,0.112-0.536-0.111-0.698C6.506,23.86,6.403,23.829,6.302,23.829z" />
                                                <path d="M9.289,25.554c-0.192,0-0.375,0.11-0.458,0.297l-1.22,2.741c-0.112,0.252,0.001,0.548,0.254,0.66     c0.254,0.112,0.548-0.002,0.66-0.254l1.22-2.741c0.112-0.252-0.001-0.548-0.254-0.66C9.426,25.567,9.357,25.554,9.289,25.554z" />
                                                <path d="M12.569,26.62c-0.231,0-0.438,0.161-0.489,0.396l-0.624,2.935c-0.057,0.27,0.115,0.535,0.385,0.593     c0.273,0.051,0.536-0.116,0.593-0.386l0.624-2.935c0.057-0.27-0.115-0.535-0.385-0.593C12.638,26.624,12.603,26.62,12.569,26.62z     " />
                                                <path d="M16,26.98c-0.276,0-0.5,0.224-0.5,0.5v3c0,0.276,0.224,0.5,0.5,0.5s0.5-0.224,0.5-0.5v-3     C16.5,27.204,16.276,26.98,16,26.98z" />
                                            </g>
                                            <g>
                                                <path d="M19.43,5.381c-0.035,0-0.07-0.004-0.105-0.011c-0.27-0.058-0.442-0.323-0.384-0.594l0.626-2.935     c0.057-0.27,0.324-0.437,0.593-0.385c0.27,0.058,0.442,0.323,0.384,0.594l-0.626,2.935C19.868,5.22,19.661,5.381,19.43,5.381z" />
                                                <path d="M22.709,6.446c-0.068,0-0.137-0.014-0.203-0.043c-0.252-0.113-0.366-0.408-0.253-0.661l1.223-2.74     c0.113-0.251,0.409-0.365,0.66-0.253c0.252,0.113,0.366,0.408,0.253,0.661l-1.223,2.74C23.083,6.336,22.901,6.446,22.709,6.446z" />
                                                <path d="M25.697,8.171c-0.102,0-0.205-0.031-0.293-0.096C25.18,7.913,25.13,7.6,25.293,7.377l1.766-2.427     c0.162-0.224,0.475-0.272,0.698-0.11c0.224,0.162,0.273,0.476,0.11,0.698l-1.766,2.427C26.004,8.1,25.852,8.171,25.697,8.171z" />
                                                <path d="M28.261,10.479c-0.137,0-0.273-0.056-0.372-0.166c-0.185-0.205-0.168-0.521,0.037-0.706L30.158,7.6     c0.205-0.186,0.521-0.169,0.706,0.038c0.185,0.205,0.168,0.521-0.037,0.706l-2.231,2.007C28.5,10.437,28.38,10.479,28.261,10.479     z" />
                                                <path d="M3.738,10.479c-0.12,0-0.239-0.042-0.334-0.129L1.174,8.342C0.968,8.157,0.952,7.841,1.137,7.636     S1.639,7.413,1.843,7.6l2.229,2.009c0.206,0.185,0.222,0.501,0.037,0.706C4.011,10.424,3.875,10.479,3.738,10.479z" />
                                                <path d="M6.302,8.171c-0.155,0-0.307-0.071-0.405-0.206L4.133,5.537C3.971,5.313,4.021,5.001,4.244,4.839     c0.225-0.163,0.536-0.113,0.699,0.11l1.763,2.428c0.162,0.224,0.112,0.536-0.111,0.698C6.506,8.14,6.403,8.171,6.302,8.171z" />
                                                <path d="M9.289,6.446c-0.192,0-0.375-0.11-0.458-0.297l-1.22-2.741C7.5,3.156,7.613,2.86,7.866,2.748     C8.12,2.636,8.414,2.75,8.526,3.002l1.22,2.741c0.112,0.252-0.001,0.548-0.254,0.66C9.426,6.433,9.357,6.446,9.289,6.446z" />
                                                <path d="M12.569,5.38c-0.231,0-0.438-0.161-0.489-0.396l-0.624-2.935c-0.057-0.27,0.115-0.535,0.385-0.593     c0.273-0.051,0.536,0.116,0.593,0.386l0.624,2.935c0.057,0.27-0.115,0.535-0.385,0.593C12.638,5.376,12.603,5.38,12.569,5.38z" />
                                                <path d="M16,5.02c-0.276,0-0.5-0.224-0.5-0.5v-3c0-0.276,0.224-0.5,0.5-0.5s0.5,0.224,0.5,0.5v3     C16.5,4.796,16.276,5.02,16,5.02z" />
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                            </figure>
                        </i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>Our vision is to redefine road freight in Pakistan by harnessing the power of digital technology, and creating hassle-free logistics solutions that are accessible to all. We aim to offer a truly "tension-free" experience through our digital platform, transforming the way goods are moved across the country.</p>
                </div>
                <!-- End Single features -->
            </div>
            <div class="col-lg-6 col-12">
                <!-- Start Single features -->
                <div class="single-features">
                    <div class="signle-icon">
                        <i>
                            <figure>
                                <svg version="1.0" viewBox="0 0 300.0 300.0">
                                    <g transform="translate(0.000000,300.0) scale(0.100000,-0.100000)"
                                        stroke="none">
                                        <path d="M1461 2859 c-81 -49 -223 -230 -314 -399 -89 -166 -157 -379 -172 -544 -7 -76 -7 -76 -65 -136 -73 -74 -132 -172 -162 -270 -18 -59 -22 -98 -22 -185 0 -118 16 -188 62 -280 41 -82 60 -105 90 -105 37 0 46 7 97 80 47 67 55 94 30 104 -25 9 -38 -2 -79 -64 -21 -33 -40 -60 -43 -60 -2 0 -20 33 -39 73 -98 207 -70 448 72 622 25 32 44 65 44 79 0 31 16 42 28 19 7 -12 5 -21 -5 -32 -13 -12 -14 -31 -9 -104 11 -138 36 -292 66 -399 20 -72 -4 -68 459 -68 477 0 440 -7 467 91 25 93 52 260 59 364 6 86 5 103 -9 114 -17 14 -22 46 -8 55 4 2 13 -4 20 -14 6 -11 8 -21 3 -24 -4 -3 14 -29 40 -57 118 -128 171 -324 138 -505 -11 -57 -75 -214 -88 -214 -3 1 -24 28 -45 61 -44 68 -48 71 -70 63 -28 -11 -17 -47 35 -116 55 -76 87 -88 127 -45 49 53 100 186 110 293 21 203 -49 395 -192 534 -54 52 -54 53 -61 129 -15 162 -86 383 -177 551 -88 163 -229 340 -309 389 -41 25 -37 25 -78 0z m105 -103 c209 -216 365 -549 396 -848 18 -166 -9 -444 -60 -623 l-8 -30 -394 0 -394 0 -13 50 c-7 28 -23 104 -35 170 -25 144 -30 430 -9 535 30 151 107 350 187 483 84 139 232 317 264 317 8 0 37 -24 66 -54z" />
                                        <path d="M1398 2295 c-136 -50 -216 -172 -206 -315 15 -212 223 -344 422 -269 154 57 236 244 176 402 -29 77 -100 148 -175 176 -65 24 -160 27 -217 6z m226 -79 c160 -94 167 -320 13 -423 -195 -131 -447 63 -372 287 22 65 84 131 146 153 64 24 156 17 213 -17z" />
                                        <path d="M1185 2775 c-5 -2 -48 -15 -95 -30 -420 -135 -766 -511 -867 -945 -24 -107 -28 -147 -28 -315 0 -171 13 -255 60 -399 114 -350 398 -657 737 -797 40 -16 122 -43 182 -59 116 -31 140 -29 134 13 -2 15 -24 24 -113 47 -245 63 -420 165 -596 347 -124 128 -201 249 -263 410 -201 519 -32 1113 413 1449 107 81 279 168 402 203 86 25 94 29 94 52 0 18 -6 24 -25 26 -14 1 -29 0 -35 -2z" />
                                        <path d="M1754 2766 c-11 -28 3 -45 43 -52 63 -11 172 -53 273 -105 570 -292 828 -978 590 -1572 -44 -110 -97 -205 -165 -294 -68 -91 -231 -241 -328 -301 -105 -66 -273 -135 -387 -160 -87 -19 -107 -35 -80 -66 13 -16 77 -4 214 39 380 121 706 447 831 831 49 150 60 227 60 419 0 197 -11 264 -68 425 -132 379 -444 688 -821 814 -111 37 -154 43 -162 22z" />
                                        <path d="M1271 1116 c-10 -12 -11 -23 -2 -48 24 -68 24 -68 231 -68 207 0 207 0 231 69 10 27 9 35 -4 48 -21 22 -46 9 -53 -27 l-6 -30 -167 0 -167 0 -9 32 c-11 37 -35 47 -54 24z" />
                                        <path d="M1402 854 c-73 -37 -122 -131 -122 -235 0 -74 46 -214 109 -334 66 -126 93 -150 138 -125 36 20 134 210 168 325 45 154 21 279 -68 349 -35 28 -47 31 -115 34 -56 2 -86 -2 -110 -14z m203 -86 c78 -85 67 -217 -37 -430 -34 -70 -65 -128 -68 -128 -7 1 -89 165 -116 234 -53 133 -51 252 3 317 35 41 57 49 127 46 53 -3 62 -7 91 -39z" />
                                    </g>
                                </svg>
                            </figure>
                        </i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>We are on a mission to transform Pakistan’s freight transport culture by integrating cutting-edge technology into every aspect of logistics. With a strong commitment to excellence and sustainability, LoadKaroo is set to reshape the trucking industry, ensuring faster, smarter, and more reliable freight solutions.</p>
                </div>
                <!-- End Single features -->
            </div>
        </div>
    </div>
</section>

<!--/End Start schedule Area -->
<section class="call-action overlay" style="background-image: url('<?= baseUrl('') ?>img/csr-vg.png'); overflow: hidden;">
    <div class="row">
        <div class="col-sm-12">
            <div class="content">
                <h2>Our Corporate and Social Responsibility (CSR)</h2>
                <p>At LoadKaroo, we believe that true success is measured by the positive impact we create for others. That’s why we’ve committed to sharing a portion of our revenue to support individuals and communities in need. Our social outreach program focuses on providing assistance and relief to those facing challenges, ensuring that we give back to the very people who help us grow.</p>
                <p>By dedicating a portion of our revenue, LoadKaroo ensures that our growth translates into tangible benefits for society. We believe that businesses have a responsibility to drive positive change, and we are proud to play our part in building a better tomorrow. Our commitment to social responsibility is not just a side initiative—it is woven into the fabric of everything we do, as we continue to support those in need, one step at a time.</p>
            </div>
        </div>
    </div>
</section>


<!-- Start Blog Area -->
<section class="blog section" id="ourTeam">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Meet Our Leaders Rooting for LoadKaroo's Success</h2>
                    <img src="<?= baseUrl('') ?>/img/section-img.png" alt="#">
                    <p>At LoadKaroo, our leadership team brings together a wealth of experience from various sectors, ensuring that every aspect of our operations, from client relations to technology, runs smoothly and efficiently. With a shared commitment to innovation, reliability, and service excellence, our team is at the heart of what makes LoadKaroo a trusted name</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-2 col-md-12 col-12">
            </div>
            <div class="col-lg-4 col-md-6 col-12">
                <!-- Single Blog -->
                <div class="single-news">
                    <!-- <div class="news-head">
							<img src="<?= baseUrl('') ?>/img/blog1.jpg" alt="#">
						</div> -->
                    <div class="news-body">
                        <div class="news-content">
                            <h2><a href="javascript::void(0)">Syed Noor Shah Hamdani</a></h2>
                            <div class="date">
                                Chief Executive Officer
                            </div>
                            <p class="text">With over 5 years of expertise in the logistics industry, SNH spearheads transporter relationships and oversees the bidding process at LoadKaroo. His deep understanding of market dynamics ensures that clients benefit from competitive rates while fostering strong, reliable partnerships with transporters.</p>
                        </div>
                    </div>
                </div>
                <!-- End Single Blog -->
            </div>
            <div class="col-lg-4 col-md-6 col-12">
                <!-- Single Blog -->
                <div class="single-news">
                    <!-- <div class="news-head">
							<img src="<?= baseUrl('') ?>/img/blog2.jpg" alt="#">
						</div> -->
                    <div class="news-body">
                        <div class="news-content">
                            <h2><a href="javascript::void(0)">Mubassir Ahmed</a></h2>
                            <div class="date">Chief Technology Officer</div>
                            <p class="text">a technology innovator with 12 years of experience in software development, leads LoadKaroo’s technology initiatives. He ensures the seamless operation of our digital platform, continuously enhancing user experiences and optimizing logistics processes to meet evolving industry needs.</p>
                        </div>
                    </div>
                </div>
                <!-- End Single Blog -->
            </div>
        </div>
    </div>
</section>
<!-- End Blog Area -->

<?php include_once('../foot.php') ?>