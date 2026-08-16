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
    <h4>Category List</h4>
</div>

<div class="card-body">

<div class="d-flex justify-content-between mb-3">

<form method="GET" class="d-flex">

<input type="text"
name="search"
class="form-control"
placeholder="Search Category..."
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

<button type="submit" class="btn btn-primary ms-2">
Search
</button>

<a href="view_category.php" class="btn btn-secondary ms-2">
Reset
</a>

</form>

<a href="add_category.php" class="btn btn-success">
Add Category
</a>

</div>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Category Name</th>
<th>Description</th>
<th>Status</th>
<th width="180">Action</th>

</tr>

</thead>

<tbody>

<?php

if(isset($_GET['search']) && $_GET['search']!="")
{
    $search=mysqli_real_escape_string($conn,$_GET['search']);

    $sql="SELECT * FROM categories
          WHERE category_name LIKE '%$search%'
          OR description LIKE '%$search%'
          ORDER BY category_id DESC";
}
else
{
    $sql="SELECT * FROM categories
          ORDER BY category_id DESC";
}

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['category_id']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td><?php echo $row['description']; ?></td>

<td>

<?php
if($row['status']=="Active")
{
echo "<span class='badge bg-success'>Active</span>";
}
else
{
echo "<span class='badge bg-danger'>Inactive</span>";
}
?>

</td>

<td>

<a href="edit_category.php?id=<?php echo $row['category_id']; ?>"
class="btn btn-primary btn-sm">

Edit

</a>

<a href="delete_category.php?id=<?php echo $row['category_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this category?')">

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

<td colspan="5" class="text-center text-danger">

No Record Found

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