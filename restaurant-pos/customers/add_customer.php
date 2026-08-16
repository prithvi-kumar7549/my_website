<?php

include("../includes/session.php");
include("../config/db.php");

if(isset($_POST['save_customer']))
{
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "INSERT INTO customers
            (customer_name, phone, email, address)
            VALUES
            ('$customer_name', '$phone', '$email', '$address')";

    if(mysqli_query($conn, $sql))
    {
        header("Location: view_customers.php?msg=added");
        exit();
    }
    else
    {
        $error = "Customer not added!";
    }
}

include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");

?>

<div class="content">

    <div class="container-fluid">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">
                    <i class="bi bi-person-plus"></i>
                    Add Customer
                </h4>

            </div>

            <div class="card-body">

                <?php
                if(isset($error))
                {
                ?>

                    <div class="alert alert-danger">
                        <?php echo $error; ?>
                    </div>

                <?php
                }
                ?>

                <form method="POST">

                    <div class="row">

                        <!-- Customer Name -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Customer Name
                            </label>

                            <input
                            type="text"
                            name="customer_name"
                            class="form-control"
                            placeholder="Enter Customer Name"
                            required>

                        </div>


                        <!-- Phone -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Phone Number
                            </label>

                            <input
                            type="text"
                            name="phone"
                            class="form-control"
                            placeholder="Enter Phone Number"
                            required>

                        </div>


                        <!-- Email -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter Email">

                        </div>


                        <!-- Address -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Address
                            </label>

                            <textarea
                            name="address"
                            class="form-control"
                            rows="3"
                            placeholder="Enter Address"></textarea>

                        </div>

                    </div>


                    <button
                    type="submit"
                    name="save_customer"
                    class="btn btn-success">

                        <i class="bi bi-save"></i>
                        Save Customer

                    </button>


                    <a
                    href="view_customers.php"
                    class="btn btn-secondary">

                        <i class="bi bi-eye"></i>
                        View Customers

                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

<?php
include("../includes/footer.php");
?>