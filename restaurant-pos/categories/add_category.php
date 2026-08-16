<?php
include("../includes/session.php");

include("../includes/header.php");
include("../includes/sidebar.php");
include("../includes/topbar.php");
include("../config/db.php");
?>

<div class="content">

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>Add New Category</h4>

</div>

<div class="card-body">

<form action="save_category.php" method="POST">

<div class="mb-3">

<label class="form-label">

Category Name

</label>

<input
type="text"
name="category_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Description

</label>

<textarea
name="description"
class="form-control"
rows="4"></textarea>

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option value="Active">

Active

</option>

<option value="Inactive">

Inactive

</option>

</select>

</div>

<button type="submit" name="save_category" class="btn btn-success">
    Save Category
</button>
<a
href="view_category.php"
class="btn btn-secondary">

View Categories

</a>

</form>

</div>

</div>

</div>

</div>

<?php
include("../includes/footer.php");
?>