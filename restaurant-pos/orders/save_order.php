<?php
include("../includes/session.php");
include("../config/db.php");

if(isset($_POST['save_order']))
{
    $customer_name = mysqli_real_escape_string($conn,$_POST['customer_name']);
    $table_id = $_POST['table_id'];
    $payment_method = $_POST['payment_method'];
    $order_status = $_POST['order_status'];
    $total_amount = $_POST['total_amount'];

    $query = "INSERT INTO orders
    (
        customer_name,
        table_id,
        total_amount,
        payment_method,
        order_status
    )

    VALUES
    (
        '$customer_name',
        '$table_id',
        '$total_amount',
        '$payment_method',
        '$order_status'
    )";

    if(mysqli_query($conn,$query))
    {
        echo "<script>
        alert('Order Saved Successfully');
        window.location='view_order.php';
        </script>";
    }
    else
    {
        echo "<script>
        alert('Order Save Failed');
        window.history.back();
        </script>";
    }
}
?>