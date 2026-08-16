<?php
include("../includes/session.php");
include("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");
?>

<div class="content">
<div class="container-fluid">

<form method="POST" action="save_bill.php">

<div class="row">

    <!-- LEFT SIDE -->
    <div class="col-md-8">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h4>
                    <i class="bi bi-cart"></i>
                    Restaurant POS Billing
                </h4>
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Customer -->
                    <div class="col-md-4 mb-3">

                        <label>Customer Name</label>

                        <input
                        type="text"
                        name="customer_name"
                        class="form-control"
                        placeholder="Walk In Customer"
                        value="Walk In Customer">

                    </div>

                    <!-- Table -->
                    <div class="col-md-4 mb-3">

                        <label>Select Table</label>

                        <select name="table_id" class="form-select" required>

                            <option value="">Select Table</option>

                            <?php

                            $table = mysqli_query(
                                $conn,
                                "SELECT * FROM restaurant_tables WHERE status='Available'"
                            );

                            while($t = mysqli_fetch_assoc($table))
                            {
                            ?>

                            <option value="<?php echo $t['table_id']; ?>">

                                <?php echo $t['table_name']; ?>

                            </option>

                            <?php
                            }
                            ?>

                        </select>

                    </div>

                    <!-- Payment -->
                    <div class="col-md-4 mb-3">

                        <label>Payment</label>

                        <select name="payment_method" class="form-select">

                            <option value="Cash">Cash</option>

                            <option value="UPI">UPI</option>

                            <option value="Card">Card</option>

                        </select>

                    </div>

                </div>

                <hr>

                <!-- Search Food -->

                <input
                type="text"
                id="searchFood"
                class="form-control mb-3"
                placeholder="Search Food...">

                <!-- Food Table -->

                <table
                id="foodTable"
                class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Food Name</th>

                            <th>Price</th>

                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $food = mysqli_query(
                        $conn,
                        "SELECT * FROM food_items WHERE status='Available'"
                    );

                    while($row = mysqli_fetch_assoc($food))
                    {
                    ?>

                    <tr>

                        <td>
                            <?php echo $row['food_id']; ?>
                        </td>

                        <td>
                            <?php echo $row['food_name']; ?>
                        </td>

                        <td>
                            ₹<?php echo number_format($row['price'], 2); ?>
                        </td>

                        <td>

                            <a
                            href="add_to_cart.php?id=<?php echo $row['food_id']; ?>"
                            class="btn btn-success btn-sm">

                                <i class="bi bi-plus-lg"></i>
                                Add

                            </a>

                        </td>

                    </tr>

                    <?php
                    }
                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- RIGHT SIDE -->
    <div class="col-md-4">

        <div class="card shadow">

            <div class="card-header bg-success text-white">

                <h4>
                    <i class="bi bi-cart"></i>
                    Cart
                </h4>

            </div>

            <div class="card-body">

                <table class="table table-bordered table-hover">

                    <thead class="table-light">

                        <tr>

                            <th>Food</th>

                            <th>Qty</th>

                            <th>Total</th>

                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $subtotal = 0;

                    if(
                        isset($_SESSION['cart'])
                        &&
                        count($_SESSION['cart']) > 0
                    )
                    {

                        foreach($_SESSION['cart'] as $item)
                        {

                            $total =
                            $item['price'] * $item['qty'];

                            $subtotal += $total;

                    ?>

                    <tr>

                        <td>
                            <?php echo $item['food_name']; ?>
                        </td>

                        <td class="text-nowrap">

                            <a
                            href="decrease_qty.php?id=<?php echo $item['food_id']; ?>"
                            class="btn btn-danger btn-sm">

                                -

                            </a>

                            <strong class="mx-1">

                                <?php echo $item['qty']; ?>

                            </strong>

                            <a
                            href="increase_qty.php?id=<?php echo $item['food_id']; ?>"
                            class="btn btn-success btn-sm">

                                +

                            </a>

                        </td>

                        <td>

                            ₹<?php echo number_format($total, 2); ?>

                        </td>

                        <td>

                            <a
                            href="remove_item.php?id=<?php echo $item['food_id']; ?>"
                            class="btn btn-dark btn-sm">

                                <i class="bi bi-trash"></i>

                            </a>

                        </td>

                    </tr>

                    <?php
                        }
                    }
                    else
                    {
                    ?>

                    <tr>

                        <td
                        colspan="4"
                        class="text-center text-muted">

                            Cart Empty

                        </td>

                    </tr>

                    <?php
                    }

                    $gst = $subtotal * 0.05;

                    $grand = $subtotal + $gst;

                    ?>

                    </tbody>

                </table>

                <hr>

                <h6>

                    Sub Total

                    <span class="float-end">

                        ₹<?php echo number_format($subtotal, 2); ?>

                    </span>

                </h6>


                <h6>

                    GST (18%)

                    <span class="float-end">

                        ₹<?php echo number_format($gst, 2); ?>

                    </span>

                </h6>


                <h4 class="text-success">

                    Grand Total

                    <span class="float-end">

                        ₹<?php echo number_format($grand, 2); ?>

                    </span>

                </h4>

                <hr>

                <button
                type="submit"
                class="btn btn-primary w-100">

                    <i class="bi bi-check-circle"></i>

                    Save Bill

                </button>

                <br><br>

                <a
                href="print_bill.php"
                class="btn btn-dark w-100">

                    <i class="bi bi-printer"></i>

                    Print Bill

                </a>

            </div>

        </div>

    </div>

</div>

</form>

</div>
</div>


<script>

document
.getElementById("searchFood")
.addEventListener("keyup", function()
{

    let filter =
    this.value.toLowerCase();

    let rows =
    document.querySelectorAll(
        "#foodTable tbody tr"
    );

    rows.forEach(function(row)
    {

        let text =
        row.innerText.toLowerCase();

        row.style.display =
        text.includes(filter)
        ? ""
        : "none";

    });

});

</script>


<?php
include("../includes/footer.php");
?>