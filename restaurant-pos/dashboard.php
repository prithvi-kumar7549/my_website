<?php

include("includes/session.php");
include("includes/header.php");
include("includes/sidebar.php");
include("includes/topbar.php");

?>

<div class="content">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                Dashboard
            </h2>

            <p class="text-muted mb-0">
                Welcome back! Here's what's happening in your restaurant today.
            </p>
        </div>

        <div>
            <span class="badge bg-primary px-3 py-2">
                <i class="bi bi-calendar3"></i>
                Today
            </span>
        </div>
    </div>


    <!-- Dashboard Cards -->
    <div class="row g-4">

        <!-- Total Sales -->
        <div class="col-xl-3 col-md-6">

            <div class="card-box bg1">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="mb-2">
                            Total Sales
                        </h6>

                        <h2 class="fw-bold mb-0">
                            ₹0
                        </h2>

                        <small>
                            Today's sales
                        </small>
                    </div>

                    <div class="dashboard-icon">
                        <i class="bi bi-currency-rupee"></i>
                    </div>

                </div>

            </div>

        </div>


        <!-- Orders -->
        <div class="col-xl-3 col-md-6">

            <div class="card-box bg2">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="mb-2">
                            Orders
                        </h6>

                        <h2 class="fw-bold mb-0">
                            0
                        </h2>

                        <small>
                            Total orders
                        </small>
                    </div>

                    <div class="dashboard-icon">
                        <i class="bi bi-cart-check"></i>
                    </div>

                </div>

            </div>

        </div>


        <!-- Customers -->
        <div class="col-xl-3 col-md-6">

            <div class="card-box bg3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="mb-2">
                            Customers
                        </h6>

                        <h2 class="fw-bold mb-0">
                            0
                        </h2>

                        <small>
                            Registered customers
                        </small>
                    </div>

                    <div class="dashboard-icon">
                        <i class="bi bi-people"></i>
                    </div>

                </div>

            </div>

        </div>


        <!-- Food Items -->
        <div class="col-xl-3 col-md-6">

            <div class="card-box bg4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="mb-2">
                            Food Items
                        </h6>

                        <h2 class="fw-bold mb-0">
                            0
                        </h2>

                        <small>
                            Available food items
                        </small>
                    </div>

                    <div class="dashboard-icon">
                        <i class="bi bi-cup-hot"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Quick Actions -->
    <div class="row g-4 mt-2">

        <div class="col-lg-8">

            <div class="dashboard-panel">

                <div class="panel-header">

                    <div>
                        <h5 class="fw-bold mb-1">
                            Quick Actions
                        </h5>

                        <p class="text-muted mb-0">
                            Quickly access important restaurant operations.
                        </p>
                    </div>

                </div>


                <div class="row g-3 mt-2">

                    <div class="col-md-4">

                        <a href="<?php echo BASE_URL; ?>pos/billing.php"
                           class="quick-action">

                            <i class="bi bi-receipt"></i>

                            <span>
                                Create Bill
                            </span>

                        </a>

                    </div>


                    <div class="col-md-4">

                        <a href="<?php echo BASE_URL; ?>food/add_food.php"
                           class="quick-action">

                            <i class="bi bi-plus-circle"></i>

                            <span>
                                Add Food
                            </span>

                        </a>

                    </div>


                    <div class="col-md-4">

                        <a href="<?php echo BASE_URL; ?>customers/add_customer.php"
                           class="quick-action">

                            <i class="bi bi-person-plus"></i>

                            <span>
                                Add Customer
                            </span>

                        </a>

                    </div>

                </div>

            </div>

        </div>


        <!-- System Information -->
        <div class="col-lg-4">

            <div class="dashboard-panel">

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-info-circle text-primary"></i>
                    System Information
                </h5>

                <div class="system-item">
                    <span>System Status</span>
                    <span class="badge bg-success">
                        Online
                    </span>
                </div>

                <div class="system-item">
                    <span>Billing</span>
                    <span class="text-success">
                        <i class="bi bi-check-circle"></i>
                        Active
                    </span>
                </div>

                <div class="system-item">
                    <span>Database</span>
                    <span class="text-success">
                        <i class="bi bi-check-circle"></i>
                        Connected
                    </span>
                </div>

                <div class="system-item">
                    <span>POS Version</span>
                    <span class="fw-bold">
                        1.0
                    </span>
                </div>

            </div>

        </div>

    </div>

</div>


<?php

include("includes/footer.php");

?>