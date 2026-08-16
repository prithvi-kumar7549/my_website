<?php

include("../includes/session.php");
include("../config/db.php");

$id=$_GET['id'];

$sql="DELETE FROM categories WHERE category_id='$id'";

mysqli_query($conn,$sql);

header("Location:view_category.php");

?>