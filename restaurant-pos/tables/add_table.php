<?php
include("../includes/session.php");
include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");
?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h3>Add Restaurant Table</h3>
</div>

<div class="card-body">

<form action="save_table.php" method="POST">

<div class="mb-3">
<label class="form-label">Table Name</label>
<input type="text" name="table_name" class="form-control" placeholder="Enter Table Name" required>
</div>

<div class="mb-3">
<label class="form-label">Capacity</label>
<input type="number" name="capacity" class="form-control" placeholder="Enter Capacity" required>
</div>

<div class="mb-3">
<label class="form-label">Status</label>

<select name="status" class="form-select">

<option value="Available">Available</option>

<option value="Occupied">Occupied</option>

<option value="Reserved">Reserved</option>

</select>

</div>

<button type="submit" name="save_table" class="btn btn-success">
Save Table
</button>

<a href="view_table.php" class="btn btn-secondary">
View Tables
</a>

</form>

</div>

</div>

</div>

<?php
include("../includes/footer.php");
?>