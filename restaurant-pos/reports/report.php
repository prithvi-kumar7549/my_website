<?php

include("../includes/session.php");
include("../config/db.php");

include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");

$from_date = isset($_GET['from_date'])
    ? $_GET['from_date']
    : date('Y-m-01');

$to_date = isset($_GET['to_date'])
    ? $_GET['to_date']
    : date('Y-m-d');

$from = mysqli_real_escape_string($conn, $from_date);
$to = mysqli_real_escape_string($conn, $to_date);


/* TOTAL ORDERS */

$order_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total_orders
     FROM orders
     WHERE DATE(created_at)
     BETWEEN '$from' AND '$to'"
);

$order_data = mysqli_fetch_assoc($order_query);

$total_orders = $order_data['total_orders'];


/* TOTAL SALES */

$sales_query = mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(total_amount),0) AS total_sales
     FROM orders
     WHERE DATE(created_at)
     BETWEEN '$from' AND '$to'"
);

$sales_data = mysqli_fetch_assoc($sales_query);

$total_sales = $sales_data['total_sales'];


/* CASH SALES */

$cash_query = mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(total_amount),0) AS cash_sales
     FROM orders
     WHERE payment_method='Cash'
     AND DATE(created_at)
     BETWEEN '$from' AND '$to'"
);

$cash_data = mysqli_fetch_assoc($cash_query);

$cash_sales = $cash_data['cash_sales'];


/* UPI SALES */

$upi_query = mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(total_amount),0) AS upi_sales
     FROM orders
     WHERE payment_method='UPI'
     AND DATE(created_at)
     BETWEEN '$from' AND '$to'"
);

$upi_data = mysqli_fetch_assoc($upi_query);

$upi_sales = $upi_data['upi_sales'];


/* CARD SALES */

$card_query = mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(total_amount),0) AS card_sales
     FROM orders
     WHERE payment_method='Card'
     AND DATE(created_at)
     BETWEEN '$from' AND '$to'"
);

$card_data = mysqli_fetch_assoc($card_query);

$card_sales = $card_data['card_sales'];

?>

<div class="content">

<div class="container-fluid">

<!-- PAGE TITLE -->

<div class="d-flex justify-content-between align-items-center mb-3">

<h3>
<i class="bi bi-bar-chart-fill"></i>
Sales Report
</h3>

<button
onclick="window.print()"
class="btn btn-dark">

<i class="bi bi-printer"></i>
Print Report

</button>

</div>


<!-- DATE FILTER -->

<div class="card shadow mb-4">

<div class="card-body">

<form method="GET">

<div class="row align-items-end">

<div class="col-md-4">

<label>From Date</label>

<input
type="date"
name="from_date"
class="form-control"
value="<?php echo $from_date; ?>">

</div>


<div class="col-md-4">

<label>To Date</label>

<input
type="date"
name="to_date"
class="form-control"
value="<?php echo $to_date; ?>">

</div>


<div class="col-md-4">

<button
type="submit"
class="btn btn-primary">

<i class="bi bi-search"></i>
Generate Report

</button>

</div>

</div>

</form>

</div>

</div>


<!-- REPORT CARDS -->

<div class="row">


<div class="col-md-3 mb-3">

<div class="card shadow border-primary">

<div class="card-body">

<h6>Total Orders</h6>

<h3>
<?php echo $total_orders; ?>
</h3>

</div>

</div>

</div>


<div class="col-md-3 mb-3">

<div class="card shadow border-success">

<div class="card-body">

<h6>Total Sales</h6>

<h3 class="text-success">

₹<?php echo number_format($total_sales,2); ?>

</h3>

</div>

</div>

</div>


<div class="col-md-2 mb-3">

<div class="card shadow">

<div class="card-body">

<h6>Cash</h6>

<h4>
₹<?php echo number_format($cash_sales,2); ?>
</h4>

</div>

</div>

</div>


<div class="col-md-2 mb-3">

<div class="card shadow">

<div class="card-body">

<h6>UPI</h6>

<h4>
₹<?php echo number_format($upi_sales,2); ?>
</h4>

</div>

</div>

</div>


<div class="col-md-2 mb-3">

<div class="card shadow">

<div class="card-body">

<h6>Card</h6>

<h4>
₹<?php echo number_format($card_sales,2); ?>
</h4>

</div>

</div>

</div>

</div>


<!-- ORDER REPORT -->

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

<i class="bi bi-table"></i>
Order Report

</h5>

</div>


<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>Order ID</th>
<th>Customer</th>
<th>Payment</th>
<th>Total</th>
<th>Status</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php

$orders = mysqli_query(
    $conn,
    "SELECT *
     FROM orders
     WHERE DATE(created_at)
     BETWEEN '$from' AND '$to'
     ORDER BY order_id DESC"
);

if(mysqli_num_rows($orders) > 0)
{

while($row = mysqli_fetch_assoc($orders))
{

?>

<tr>

<td>
<?php echo $row['order_id']; ?>
</td>

<td>
<?php echo htmlspecialchars($row['customer_name']); ?>
</td>

<td>

<?php echo htmlspecialchars($row['payment_method']); ?>

</td>

<td>

₹<?php echo number_format($row['total_amount'],2); ?>

</td>

<td>

<span class="badge bg-success">

<?php echo htmlspecialchars($row['order_status']); ?>

</span>

</td>

<td>

<?php echo date(
    'd-m-Y h:i A',
    strtotime($row['created_at'])
); ?>

</td>

</tr>

<?php

}

}
else
{

?>

<tr>

<td colspan="6"
class="text-center text-danger">

No Orders Found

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

</div>

</div>


<style>

@media print {

.sidebar,
.topbar,
button,
form {
    display:none !important;
}

.content {
    margin:0 !important;
    padding:0 !important;
}

}

</style>


<?php

include("../includes/footer.php");

?>