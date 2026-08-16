<?php
include("../includes/session.php");
include("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");

$id = $_GET['id'];

$query = mysqli_query($conn,"SELECT * FROM restaurant_tables WHERE table_id='$id'");
$row = mysqli_fetch_assoc($query);
?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-warning text-dark">
<h3>Edit Restaurant Table</h3>
</div>

<div class="card-body">

<form action="update_table.php" method="POST">

<input type="hidden" name="table_id" value="<?php echo $row['table_id']; ?>">

<div class="mb-3">
<label>Table Name</label>
<input type="text" name="table_name" class="form-control"
value="<?php echo $row['table_name']; ?>" required>
</div>

<div class="mb-3">
<label>Capacity</label>
<input type="number" name="capacity" class="form-control"
value="<?php echo $row['capacity']; ?>" required>
</div>

<div class="mb-3">
<label>Status</label>

<select name="status" class="form-select">

<option value="Available"
<?php if($row['status']=="Available") echo "selected"; ?>>
Available
</option>

<option value="Occupied"
<?php if($row['status']=="Occupied") echo "selected"; ?>>
Occupied
</option>

<option value="Reserved"
<?php if($row['status']=="Reserved") echo "selected"; ?>>
Reserved
</option>

</select>

</div>

<button type="submit" name="update_table"
class="btn btn-success">
Update Table
</button>

<a href="view_table.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</div>

<?php
include("../includes/footer.php");
?>