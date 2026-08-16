<?php
session_start();

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    if(isset($_SESSION['cart'][$id]))
    {
        $_SESSION['cart'][$id]['qty']++;
    }
}

header("Location: billing.php");
exit();
?>