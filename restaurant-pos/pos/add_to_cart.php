<?php
session_start();
include("../config/db.php");

if(isset($_GET['id']))
{
    $food_id = $_GET['id'];

    $query = mysqli_query($conn,"SELECT * FROM food_items WHERE food_id='$food_id'");
    $food = mysqli_fetch_assoc($query);

    if(isset($_SESSION['cart'][$food_id]))
    {
        $_SESSION['cart'][$food_id]['qty']++;
    }
    else
    {
        $_SESSION['cart'][$food_id] = array(
            'food_id'   => $food['food_id'],
            'food_name' => $food['food_name'],
            'price'     => $food['price'],
            'qty'       => 1
        );
    }

    header("Location: billing.php");
    exit();
}
?>