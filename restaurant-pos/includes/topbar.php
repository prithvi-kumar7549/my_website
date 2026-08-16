<div class="main">

    <div class="topbar">

        <h4>Restaurant POS Dashboard</h4>

        <div>

            Welcome,
            <strong><?php echo $_SESSION['username']; ?></strong>

            <a href="<?php echo BASE_URL; ?>logout.php"
               class="btn btn-danger btn-sm ms-3">

                <i class="bi bi-box-arrow-right"></i> Logout

            </a>

        </div>

    </div>