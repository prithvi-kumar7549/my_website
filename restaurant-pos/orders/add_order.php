<?php
include("../includes/session.php");
include("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");
?>

<div class="content">
<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h4>Add New Order</h4>
</div>

<div class="card-body">

<form action="save_order.php" method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label>Customer Name</label>
<input type="text" name="customer_name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Select Table</label>

<select name="table_id" class="form-select" required>

<option value="">Select Table</option>

<?php
$table = mysqli_query($conn,"SELECT * FROM restaurant_tables WHERE status='Available'");

while($row = mysqli_fetch_assoc($table))
{
?>

<option value="<?php echo $row['table_id']; ?>">
<?php echo $row['table_name']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Payment Method</label>

<select name="payment_method" class="form-select">

<option value="Cash">Cash</option>
<option value="UPI">UPI</option>
<option value="Card">Card</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Order Status</label>

<select name="order_status" class="form-select">

<option value="Pending">Pending</option>
<option value="Completed">Completed</option>
<option value="Cancelled">Cancelled</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Total Amount</label>

<input type="number" name="total_amount" class="form-control" placeholder="0.00" required>

</div>

</div>

<button type="submit" name="save_order" class="btn btn-success">
Save Order
</button>

<a href="view_order.php" class="btn btn-secondary">
View Orders
</a>

</form>

</div>

</div>

</div>
</div>

<?php include("../includes/footer.php"); ?>