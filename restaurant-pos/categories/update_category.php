<?php

include("../includes/session.php");
include("../config/db.php");

if(isset($_POST['update_category']))
{

$id=$_POST['category_id'];

$name=$_POST['category_name'];

$description=$_POST['description'];

$status=$_POST['status'];

$sql="UPDATE categories SET

category_name='$name',

description='$description',

status='$status'

WHERE category_id='$id'";

if(mysqli_query($conn,$sql))
{

header("Location:view_category.php");

}
else
{

echo mysqli_error($conn);

}

}

?>