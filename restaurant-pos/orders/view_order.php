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

<div class="card-header bg-success text-white">
<h4>Order List</h4>
</div>

<div class="card-body">

<div class="d-flex justify-content-between mb-3">

<form method="GET" class="d-flex">

<input type="text"
name="search"
class="form-control"
placeholder="Search Customer..."
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

<button type="submit" class="btn btn-primary ms-2">
Search
</button>

<a href="view_order.php" class="btn btn-secondary ms-2">
Reset
</a>

</form>

<a href="add_order.php" class="btn btn-success">
Add Order
</a>

</div>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Customer</th>
<th>Table</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
<th>Date</th>
<th width="180">Action</th>

</tr>

</thead>

<tbody>

<?php

if(isset($_GET['search']) && $_GET['search']!="")
{
    $search=mysqli_real_escape_string($conn,$_GET['search']);

    $sql="SELECT orders.*, restaurant_tables.table_name
          FROM orders
          INNER JOIN restaurant_tables
          ON orders.table_id=restaurant_tables.table_id
          WHERE customer_name LIKE '%$search%'
          ORDER BY order_id DESC";
}
else
{
    $sql="SELECT orders.*, restaurant_tables.table_name
          FROM orders
          INNER JOIN restaurant_tables
          ON orders.table_id=restaurant_tables.table_id
          ORDER BY order_id DESC";
}

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['order_id']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td><?php echo $row['table_name']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td><?php echo $row['payment_method']; ?></td>

<td>

<?php

if($row['order_status']=="Pending")
{
echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($row['order_status']=="Completed")
{
echo "<span class='badge bg-success'>Completed</span>";
}
else
{
echo "<span class='badge bg-danger'>Cancelled</span>";
}

?>

</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a href="edit_order.php?id=<?php echo $row['order_id']; ?>"
class="btn btn-primary btn-sm">

Edit

</a>

<a href="delete_order.php?id=<?php echo $row['order_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this order?')">

Delete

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

<td colspan="8" class="text-center text-danger">

No Order Found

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

<?php
include("../includes/footer.php");
?>