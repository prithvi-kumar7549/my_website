<?php
include("../includes/session.php");
include("../config/db.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    // Pehle image ka naam nikalo
    $sql = "SELECT * FROM food_items WHERE food_id='$id'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        $image = $row['image'];

        // Image delete karo
        if($image != "" && file_exists("../uploads/food/".$image))
        {
            unlink("../uploads/food/".$image);
        }

        // Database se record delete karo
        $delete = "DELETE FROM food_items WHERE food_id='$id'";

        if(mysqli_query($conn, $delete))
        {
            header("Location:view_food.php");
            exit();
        }
        else
        {
            echo "Delete Failed : ".mysqli_error($conn);
        }
    }
    else
    {
        echo "Food Item Not Found.";
    }
}
else
{
    header("Location:view_food.php");
    exit();
}
?>