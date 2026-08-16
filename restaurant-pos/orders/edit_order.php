<?php
include("../includes/session.php");
include("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT * FROM orders
WHERE order_id='$id'
");

$row = mysqli_fetch_assoc($query);
?>

<div class="content">
<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-warning">
<h4>Edit Order</h4>
</div>

<div class="card-body">

<form action="update_order.php" method="POST">

<input type="hidden"
name="order_id"
value="<?php echo $row['order_id']; ?>">

<div class="row">

<div class="col-md-6 mb-3">

<label>Customer Name</label>

<input type="text"
name="customer_name"
class="form-control"
value="<?php echo $row['customer_name']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Select Table</label>

<select name="table_id" class="form-select">

<?php

$table=mysqli_query($conn,"
SELECT * FROM restaurant_tables
");

while($t=mysqli_fetch_assoc($table))
{
?>

<option
value="<?php echo $t['table_id'];?>"

<?php
if($row['table_id']==$t['table_id'])
echo "selected";
?>

>

<?php echo $t['table_name'];?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Total Amount</label>

<input type="number"
name="total_amount"
class="form-control"
value="<?php echo $row['total_amount'];?>">

</div>

<div class="col-md-6 mb-3">

<label>Payment</label>

<select name="payment_method"
class="form-select">

<option value="Cash"
<?php if($row['payment_method']=="Cash") echo "selected"; ?>>
Cash
</option>

<option value="UPI"
<?php if($row['payment_method']=="UPI") echo "selected"; ?>>
UPI
</option>

<option value="Card"
<?php if($row['payment_method']=="Card") echo "selected"; ?>>
Card
</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Status</label>

<select name="order_status"
class="form-select">

<option value="Pending"
<?php if($row['order_status']=="Pending") echo "selected"; ?>>
Pending
</option>

<option value="Completed"
<?php if($row['order_status']=="Completed") echo "selected"; ?>>
Completed
</option>

<option value="Cancelled"
<?php if($row['order_status']=="Cancelled") echo "selected"; ?>>
Cancelled
</option>

</select>

</div>

</div>

<button
type="submit"
name="update_order"
class="btn btn-primary">

Update Order

</button>

<a href="view_order.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>
</div>

<?php
include("../includes/footer.php");
?>