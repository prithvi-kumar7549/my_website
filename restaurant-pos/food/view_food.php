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
    <h4>Food Items</h4>
</div>

<div class="card-body">

<div class="d-flex justify-content-between mb-3">

<form method="GET" class="d-flex">

<input type="text"
name="search"
class="form-control"
placeholder="Search Food..."
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

<button type="submit" class="btn btn-primary ms-2">
Search
</button>

<a href="view_food.php" class="btn btn-secondary ms-2">
Reset
</a>

</form>

<a href="add_food.php" class="btn btn-success">
Add Food
</a>

</div>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Image</th>
<th>Food Name</th>
<th>Category</th>
<th>Price</th>
<th>Status</th>
<th width="180">Action</th>

</tr>

</thead>

<tbody>

<?php

if(isset($_GET['search']) && $_GET['search']!="")
{
    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $sql = "SELECT food_items.*, categories.category_name
            FROM food_items
            INNER JOIN categories
            ON food_items.category_id = categories.category_id
            WHERE food_name LIKE '%$search%'
            OR category_name LIKE '%$search%'
            ORDER BY food_id DESC";
}
else
{
    $sql = "SELECT food_items.*, categories.category_name
            FROM food_items
            INNER JOIN categories
            ON food_items.category_id = categories.category_id
            ORDER BY food_id DESC";
}

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
    while($row=mysqli_fetch_assoc($result))
    {
?>

<tr>

<td><?php echo $row['food_id']; ?></td>

<td>
<img src="../uploads/food/<?php echo $row['image']; ?>"
width="70" height="70"
style="object-fit:cover;border-radius:8px;">
</td>

<td><?php echo $row['food_name']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td>

<?php
if($row['status']=="Available")
{
    echo "<span class='badge bg-success'>Available</span>";
}
else
{
    echo "<span class='badge bg-danger'>Out of Stock</span>";
}
?>

</td>

<td>

<a href="edit_food.php?id=<?php echo $row['food_id']; ?>"
class="btn btn-primary btn-sm">
Edit
</a>

<a href="delete_food.php?id=<?php echo $row['food_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this food item?')">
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
<td colspan="7" class="text-center text-danger">
No Food Item Found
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