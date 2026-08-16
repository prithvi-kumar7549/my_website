<?php
include("../includes/session.php");
include("../config/db.php");

if(isset($_POST['save_food']))
{
    $category_id = $_POST['category_id'];
    $food_name = mysqli_real_escape_string($conn, $_POST['food_name']);
    $price = $_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = $_POST['status'];

    // Image Upload
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    if($image != "")
    {
        $image_name = time()."_".$image;
        move_uploaded_file($tmp_name, "../uploads/food/".$image_name);
    }
    else
    {
        $image_name = "";
    }

    $sql = "INSERT INTO food_items
    (category_id, food_name, price, description, image, status)
    VALUES
    ('$category_id','$food_name','$price','$description','$image_name','$status')";

    if(mysqli_query($conn,$sql))
    {
        header("Location: view_food.php");
        exit();
    }
    else
    {
        echo "Error : ".mysqli_error($conn);
    }
}
?>