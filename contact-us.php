<?php include'header.php' ?>

        <!--page header section start-->
        <section class="page-header position-relative overflow-hidden ptb-120 bg-dark"
            style="background: url('assets/img/page-header-bg.svg')no-repeat bottom left">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <h1 class="display-5 fw-bold">Contact Us</h1>
                        <p class="lead">Seamlessly actualize client-based users after out-of-the-box value data through
                            frictionless expertise.</p>
                    </div>
                </div>
                <div class="bg-circle rounded-circle circle-shape-3 position-absolute bg-dark-light right-5"></div>
            </div>
        </section>
        <!--page header section end-->

        <!--contact us promo section start-->
        <section class="contact-promo ptb-120">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-6 mt-4 mt-lg-0">
                        <div
                            class="contact-us-promo p-5 bg-white rounded-custom custom-shadow text-center d-flex flex-column h-100">
                            <span class="fas fa-envelope fa-3x text-primary"></span>
                            <div class="contact-promo-info mb-4">
                                <h5>Email Us</h5>
                                <p>Send us an email at <strong><a href="mailto:support@risexpay.in">support@risexpay.in</a></strong>
                                    and you'll receive a reply within 24 hours</p>
                            </div>
                            <a href="mailto:support@risexpay.in"
                                class="btn btn-primary mt-auto">Email Us</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt-4 mt-lg-0">
                        <div
                            class="contact-us-promo p-5 bg-white rounded-custom custom-shadow text-center d-flex flex-column h-100">
                            <span class="fas fa-phone fa-3x text-primary"></span>
                            <div class="contact-promo-info mb-4">
                                <h5>Give Us A Call</h5>
                                <p>Our expert team is available <strong>Monday to Friday</strong> from
                                    <strong>9am to 6pm IST.</strong>
                                </p>
                            </div>
                            <a href="tel:+91 7307782639" class="btn btn-primary mt-auto">+91 7307782639</a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt-4 mt-lg-0">
                        <div
                            class="contact-us-promo p-5 bg-white rounded-custom custom-shadow text-center d-flex flex-column h-100">
                            <span class="fas fa-map-marker-alt fa-3x text-primary"></span>
                            <div class="contact-promo-info mb-4">
                                <h5>Office Location</h5>
                                <p><strong>B-19, Rajendra Nagar, Near Jingle Bells School, Bareilly, 243001</strong>
                                    <br>India
                                </p>
                            </div>
                            <a href="#" class="btn btn-primary mt-auto">View Location</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--contact us promo section end-->

        <!--contact us form start-->
        <section class="contact-us-form pt-60 pb-120"
            style="background: url('assets/img/shape/contact-us-bg.svg')no-repeat center bottom">
            <div class="container">
                <div class="row justify-content-lg-between align-items-center">
                    <div class="col-lg-6 col-md-8">
                        <div class="section-heading">
                            <h2>Talk to Our Sales & Marketing Department Team</h2>
                            <p>Collaboratively promote client-focused convergence vis-a-vis customer directed alignments
                                via
                                standardized infrastructures.</p>
                        </div>
                       
                            <form action="send-contact.php" method="POST" class="register-form">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label class="mb-1">First name *</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="fname" class="form-control" required placeholder="First name">
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label class="mb-1">Last name</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="lname" class="form-control" placeholder="Last name">
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label class="mb-1">Phone *</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="phone" class="form-control" required placeholder="Phone">
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label class="mb-1">Email *</label>
                                        <div class="input-group mb-3">
                                            <input type="email" name="email" class="form-control" required placeholder="Email">
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label class="mb-1">Message *</label>
                                        <div class="input-group mb-3">
                                            <textarea name="message" class="form-control" required placeholder="How can we help you?" style="height:120px"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary mt-4">Get in Touch</button>
                            </form>
                    </div>
                    <div class="col-lg-5 col-md-10">
                        <div class="contact-us-img">
                            <img src="assets/img/contact-us-img-2.svg" alt="contact us" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--contact us form end-->
<?php include'footer.php' ?>