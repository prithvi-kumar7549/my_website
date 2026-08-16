<?php
include("../includes/session.php");
include("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");

$id = $_GET['id'];

$sql = "SELECT * FROM food_items WHERE food_id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<div class="content">
<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-warning text-dark">
<h4>Edit Food Item</h4>
</div>

<div class="card-body">

<form action="update_food.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="food_id" value="<?php echo $row['food_id']; ?>">

<div class="row">

<div class="col-md-6 mb-3">
<label>Food Name</label>
<input type="text" name="food_name" class="form-control"
value="<?php echo $row['food_name']; ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>Category</label>

<select name="category_id" class="form-select" required>

<?php

$cat = mysqli_query($conn,"SELECT * FROM categories WHERE status='Active'");

while($c=mysqli_fetch_assoc($cat))
{
?>

<option value="<?php echo $c['category_id']; ?>"

<?php

if($row['category_id']==$c['category_id'])
{
echo "selected";
}

?>

>

<?php echo $c['category_name']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-6 mb-3">
<label>Price</label>
<input type="number" name="price" class="form-control"
value="<?php echo $row['price']; ?>" required>
</div>

<div class="col-md-6 mb-3">

<label>Status</label>

<select name="status" class="form-select">

<option value="Available"

<?php
if($row['status']=="Available") echo "selected";
?>

>

Available

</option>

<option value="Out of Stock"

<?php
if($row['status']=="Out of Stock") echo "selected";
?>

>

Out of Stock

</option>

</select>

</div>

<div class="col-md-12 mb-3">

<label>Description</label>

<textarea name="description" class="form-control" rows="3"><?php echo $row['description']; ?></textarea>

</div>

<div class="col-md-6 mb-3">

<label>Current Image</label><br>

<img src="../uploads/food/<?php echo $row['image']; ?>" width="120">

</div>

<div class="col-md-6 mb-3">

<label>Change Image</label>

<input type="file" name="image" class="form-control">

<input type="hidden" name="old_image" value="<?php echo $row['image']; ?>">

</div>

</div>

<button type="submit" name="update_food" class="btn btn-primary">
Update Food
</button>

<a href="view_food.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>