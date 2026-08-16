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

<div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

<h4 class="mb-0">
<i class="bi bi-people-fill"></i>
View Customers
</h4>

<a href="add_customer.php" class="btn btn-light btn-sm">
<i class="bi bi-person-plus"></i>
Add Customer
</a>

</div>

<div class="card-body">

<?php if(isset($_GET['msg']) && $_GET['msg'] == 'added') { ?>

<div class="alert alert-success">
Customer Added Successfully!
</div>

<?php } ?>

<!-- Search Box -->

<input
type="text"
id="searchCustomer"
class="form-control mb-3"
placeholder="Search by Name, Phone or Email...">

<div class="table-responsive">

<table class="table table-bordered table-hover" id="customerTable">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Address</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php

$query = mysqli_query(
    $conn,
    "SELECT * FROM customers ORDER BY customer_id DESC"
);

if(mysqli_num_rows($query) > 0)
{
    while($row = mysqli_fetch_assoc($query))
    {
?>

<tr>

<td><?php echo $row['customer_id']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['address']; ?></td>

<td>

<a
href="edit_customer.php?id=<?php echo $row['customer_id']; ?>"
class="btn btn-primary btn-sm">

<i class="bi bi-pencil-square"></i>
Edit

</a>

<a
href="delete_customer.php?id=<?php echo $row['customer_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this customer?')">

<i class="bi bi-trash"></i>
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

<td colspan="6" class="text-center text-muted">
No Customer Found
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

<script>

document.getElementById("searchCustomer").addEventListener("keyup", function() {

let filter = this.value.toLowerCase();

let rows = document.querySelectorAll("#customerTable tbody tr");

rows.forEach(function(row) {

let text = row.innerText.toLowerCase();

row.style.display = text.includes(filter) ? "" : "none";

});

});

</script>

<?php
include("../includes/footer.php");
?>