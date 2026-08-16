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
<h4>Add Food Item</h4>
</div>

<div class="card-body">

<form action="save_food.php" method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">
<label>Food Name</label>
<input type="text" name="food_name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Category</label>

<select name="category_id" class="form-select" required>

<option value="">Select Category</option>

<?php
$sql="SELECT * FROM categories WHERE status='Active'";
$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{
?>

<option value="<?php echo $row['category_id']; ?>">
<?php echo $row['category_name']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="col-md-6 mb-3">
<label>Price (₹)</label>
<input type="number" name="price" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Status</label>

<select name="status" class="form-select">

<option value="Available">Available</option>

<option value="Out of Stock">Out of Stock</option>

</select>

</div>

<div class="col-md-12 mb-3">
<label>Description</label>
<textarea name="description" class="form-control" rows="3"></textarea>
</div>

<div class="col-md-12 mb-3">
<label>Food Image</label>
<input type="file" name="image" class="form-control" accept="image/*" required>
</div>

</div>

<button type="submit" name="save_food" class="btn btn-success">
Save Food
</button>

<a href="view_food.php" class="btn btn-secondary">
View Food
</a>

</form>

</div>

</div>

</div>
</div>

<?php include("../includes/footer.php"); ?>