<?php
include("../includes/session.php");
include("../config/db.php");

if(isset($_POST['save_category']))
{
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $description   = mysqli_real_escape_string($conn, $_POST['description']);
    $status        = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "INSERT INTO categories(category_name, description, status)
            VALUES('$category_name','$description','$status')";

    if(mysqli_query($conn,$sql))
    {
        header("Location:view_category.php");
        exit();
    }
    else
    {
        echo "Error : ".mysqli_error($conn);
    }
}
?>