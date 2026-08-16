<?php
include("../includes/session.php");
include("../config/db.php");
include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");

$id = $_GET['id'];

$sql = "SELECT * FROM categories WHERE category_id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<div class="content">
<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-warning text-dark">
<h4>Edit Category</h4>
</div>

<div class="card-body">

<form action="update_category.php" method="POST">

<input type="hidden" name="category_id" value="<?php echo $row['category_id']; ?>">

<div class="mb-3">
<label>Category Name</label>
<input type="text" name="category_name" class="form-control"
value="<?php echo $row['category_name']; ?>" required>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control"><?php echo $row['description']; ?></textarea>
</div>

<div class="mb-3">
<label>Status</label>

<select name="status" class="form-select">

<option value="Active" <?php if($row['status']=="Active") echo "selected"; ?>>Active</option>

<option value="Inactive" <?php if($row['status']=="Inactive") echo "selected"; ?>>Inactive</option>

</select>

</div>

<button type="submit" name="update_category" class="btn btn-primary">
Update Category
</button>

<a href="view_category.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</div>
</div>

<?php include("../includes/footer.php"); ?>