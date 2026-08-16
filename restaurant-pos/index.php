<?php
include("config/db.php");
include("includes/header.php");

include("includes/navbar.php");

?>

<section id="home" class="hero-section"
style="background-image: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
url('assets/images/hero1.png');">

    <div class="container">

        <div class="row align-items-center min-vh-75">

            <div class="col-lg-8 text-white">

                <span class="badge bg-warning text-dark mb-3 px-3 py-2">
                    Restaurant Management Made Easy
                </span>

                <h1 class="display-3 fw-bold">
                    Restaurant POS &
                    <br>
                    Management System
                </h1>

                <p class="lead mt-3">
                    Manage your restaurant smarter with fast billing,
                    food management, table management, customers
                    and powerful sales reports — all from one system.
                </p>

                <div class="mt-4">

                    <a href="login.php"
                       class="btn btn-warning btn-lg px-4 me-2">

                        <i class="bi bi-box-arrow-in-right"></i>
                        Get Started

                    </a>

                    <a href="#features"
                       class="btn btn-outline-light btn-lg px-4">

                        Explore Features

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<section id="features" class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Our Features</h2>
        <p class="text-muted">
            Everything you need to manage your restaurant professionally.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card feature-card h-100 text-center p-4">
                <i class="bi bi-cup-hot fs-1 text-warning"></i>
                <h4 class="mt-3">Food Management</h4>
                <p>Add, Edit, Search and Manage Food Items Easily.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card h-100 text-center p-4">
                <i class="bi bi-receipt fs-1 text-warning"></i>
                <h4 class="mt-3">Billing System</h4>
                <p>Generate Fast and Accurate Bills in One Click.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card h-100 text-center p-4">
                <i class="bi bi-box-seam fs-1 text-warning"></i>
                <h4 class="mt-3">Inventory</h4>
                <p>Track Stock and Get Low Inventory Alerts.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card h-100 text-center p-4">
                <i class="bi bi-graph-up fs-1 text-warning"></i>
                <h4 class="mt-3">Reports</h4>
                <p>View Daily, Weekly and Monthly Sales Reports.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card h-100 text-center p-4">
                <i class="bi bi-people fs-1 text-warning"></i>
                <h4 class="mt-3">Customer Management</h4>
                <p>Maintain Customer Information and Order History.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card h-100 text-center p-4">
                <i class="bi bi-grid fs-1 text-warning"></i>
                <h4 class="mt-3">Table Reservation</h4>
                <p>Manage Tables and Reservations Efficiently.</p>
            </div>
        </div>

    </div>

</section>
<!-- PRICING SECTION -->

<section id="pricing" class="container py-5">

    <div class="text-center mb-5">

        <h2 class="fw-bold">
            Simple & Affordable Pricing
        </h2>

        <p class="text-muted">
            Choose the plan that fits your restaurant.
        </p>

    </div>

    <div class="row g-4 justify-content-center">

        <!-- BASIC -->

        <div class="col-md-4">

            <div class="card h-100 shadow border-0 text-center">

                <div class="card-body p-4">

                    <h4 class="fw-bold">
                        Basic
                    </h4>

                    <h2 class="text-primary my-4">
                        ₹999
                        <small class="text-muted fs-6">
                            /month
                        </small>
                    </h2>

                    <p>✓ POS Billing</p>
                    <p>✓ Food Management</p>
                    <p>✓ Table Management</p>
                    <p>✓ Basic Reports</p>

                    <a href="login.php"
                       class="btn btn-outline-primary w-100 mt-3">

                        Get Started

                    </a>

                </div>

            </div>

        </div>


        <!-- STANDARD -->

        <div class="col-md-4">

            <div class="card h-100 shadow border-primary text-center">

                <div class="card-header bg-primary text-white">

                    <strong>
                        Most Popular
                    </strong>

                </div>

                <div class="card-body p-4">

                    <h4 class="fw-bold">
                        Standard
                    </h4>

                    <h2 class="text-primary my-4">
                        ₹1,999
                        <small class="text-muted fs-6">
                            /month
                        </small>
                    </h2>

                    <p>✓ Everything in Basic</p>
                    <p>✓ Customer Management</p>
                    <p>✓ Sales Reports</p>
                    <p>✓ Invoice & Printing</p>

                    <a href="login.php"
                       class="btn btn-primary w-100 mt-3">

                        Get Started

                    </a>

                </div>

            </div>

        </div>


        <!-- PREMIUM -->

        <div class="col-md-4">

            <div class="card h-100 shadow border-0 text-center">

                <div class="card-body p-4">

                    <h4 class="fw-bold">
                        Premium
                    </h4>

                    <h2 class="text-success my-4">
                        ₹2,999
                        <small class="text-muted fs-6">
                            /month
                        </small>
                    </h2>

                    <p>✓ Everything in Standard</p>
                    <p>✓ Advanced Reports</p>
                    <p>✓ Inventory Management</p>
                    <p>✓ Priority Support</p>

                    <a href="login.php"
                       class="btn btn-success w-100 mt-3">

                        Get Started

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- CONTACT SECTION -->

<section id="contact" class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Contact Us
            </h2>

            <p class="text-muted">
                Have a question? Get in touch with us.
            </p>

        </div>

        <div class="row g-4 justify-content-center">

            <!-- CONTACT INFO -->

            <div class="col-md-5">

                <div class="card shadow border-0 h-100">

                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-4">
                            Get In Touch
                        </h4>

                        <p>
                            <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                            Siwan, Bihar, India
                        </p>

                        <p>
                            <i class="bi bi-telephone-fill text-primary me-2"></i>
                            +91 XXXXX XXXXX
                        </p>

                        <p>
                            <i class="bi bi-envelope-fill text-primary me-2"></i>
                            info@restaurantpos.com
                        </p>

                        <hr>

                        <p class="text-muted">
                            We help restaurants manage billing,
                            food items, tables, customers and
                            sales reports easily from one system.
                        </p>

                    </div>

                </div>

            </div>


            <!-- CONTACT FORM -->

            <div class="col-md-7">

                <div class="card shadow border-0">

                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-4">
                            Send Us a Message
                        </h4>

                        <form method="POST">

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Name
                                    </label>

                                    <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Your Name"
                                    required>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Phone
                                    </label>

                                    <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    placeholder="Your Phone"
                                    required>

                                </div>

                            </div>


                            <div class="mb-3">

                                <label class="form-label">
                                    Email
                                </label>

                                <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Your Email">

                            </div>


                            <div class="mb-3">

                                <label class="form-label">
                                    Message
                                </label>

                                <textarea
                                name="message"
                                class="form-control"
                                rows="5"
                                placeholder="Write your message..."
                                required></textarea>

                            </div>


                            <button
                            type="submit"
                            class="btn btn-primary px-4">

                                <i class="bi bi-send"></i>
                                Send Message

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Software Preview</h2>
        <p class="text-muted">
            See how our Restaurant POS looks in action.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow border-0">
                <img src="assets/images/dashboard.png" class="card-img-top">
                <div class="card-body text-center">
                    <h5>Dashboard</h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0">
                <img src="assets/images/billing.png" class="card-img-top">
                <div class="card-body text-center">
                    <h5>Billing System</h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0">
                <img src="assets/images/food.png" class="card-img-top">
                <div class="card-body text-center">
                    <h5>Food Management</h5>
                </div>
            </div>
        </div>

    </div>

</section>
<?php

include("includes/footer.php");

?>