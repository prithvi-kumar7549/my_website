<?php
include("../includes/session.php");
include("../config/db.php");

if(isset($_POST['update_food']))
{
    $food_id = $_POST['food_id'];
    $category_id = $_POST['category_id'];
    $food_name = mysqli_real_escape_string($conn, $_POST['food_name']);
    $price = $_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = $_POST['status'];

    $old_image = $_POST['old_image'];

    // Check New Image
    if($_FILES['image']['name'] != "")
    {
        $image = time()."_".$_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, "../uploads/food/".$image);

        // Delete Old Image
        if($old_image != "" && file_exists("../uploads/food/".$old_image))
        {
            unlink("../uploads/food/".$old_image);
        }
    }
    else
    {
        $image = $old_image;
    }

    $sql = "UPDATE food_items SET

            category_id='$category_id',
            food_name='$food_name',
            price='$price',
            description='$description',
            image='$image',
            status='$status'

            WHERE food_id='$food_id'";

    if(mysqli_query($conn,$sql))
    {
        header("Location:view_food.php");
        exit();
    }
    else
    {
        echo "Error : ".mysqli_error($conn);
    }
}
?>