<?php
session_start();
include("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0)
    {
        die("Cart is Empty.");
    }

    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $table_id = $_POST['table_id'];
    $payment_method = $_POST['payment_method'];

    $subtotal = 0;

    foreach ($_SESSION['cart'] as $item)
    {
        $subtotal += ($item['price'] * $item['qty']);
    }

    $gst = $subtotal * 0.05;
    $grand_total = $subtotal + $gst;

    $status = "Pending";

    $order = "INSERT INTO orders
    (customer_name, table_id, total_amount, payment_method, order_status)
    VALUES
    ('$customer_name','$table_id','$grand_total','$payment_method','$status')";

    if (mysqli_query($conn, $order))
    {
        $order_id = mysqli_insert_id($conn);

        foreach ($_SESSION['cart'] as $item)
        {
            $food_id = $item['food_id'];
            $price = $item['price'];
            $qty = $item['qty'];
            $total = $price * $qty;

            mysqli_query($conn,"
            INSERT INTO order_items
            (order_id, food_id, price, qty, subtotal)
            VALUES
            ('$order_id','$food_id','$price','$qty','$total')
            ");
        }

        mysqli_query($conn,"
        UPDATE restaurant_tables
        SET status='Occupied'
        WHERE table_id='$table_id'
        ");

        unset($_SESSION['cart']);

        header("Location: invoice.php?id=".$order_id);
        exit();
    }
    else
    {
        echo mysqli_error($conn);
    }
}
?>