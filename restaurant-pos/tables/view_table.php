<?php
include("../includes/session.php");
include("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");
?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-success text-white d-flex justify-content-between">

<h3>Restaurant Table List</h3>

<a href="add_table.php" class="btn btn-light">
Add Table
</a>

</div>

<div class="card-body">

<form method="GET">

<div class="row mb-3">

<div class="col-md-4">

<input type="text"
name="search"
class="form-control"
placeholder="Search Table Name..."
value="<?php if(isset($_GET['search'])) echo $_GET['search']; ?>">

</div>

<div class="col-md-2">

<button class="btn btn-primary">
Search
</button>

</div>

</div>

</form>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Table Name</th>

<th>Capacity</th>

<th>Status</th>

<th width="170">Action</th>

</tr>

</thead>

<tbody>

<?php

if(isset($_GET['search']))
{
    $search=$_GET['search'];

    $query="SELECT * FROM restaurant_tables
            WHERE table_name LIKE '%$search%'
            ORDER BY table_id DESC";
}
else
{
    $query="SELECT * FROM restaurant_tables
            ORDER BY table_id DESC";
}

$result=mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['table_id']; ?></td>

<td><?php echo $row['table_name']; ?></td>

<td><?php echo $row['capacity']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="edit_table.php?id=<?php echo $row['table_id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_table.php?id=<?php echo $row['table_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this table?')">
Delete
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

<?php
include("../includes/footer.php");
?>