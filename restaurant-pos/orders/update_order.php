<?php

include("../includes/session.php");
include("../config/db.php");

if(isset($_POST['update_order']))
{
$id=$_POST['order_id'];

$customer=$_POST['customer_name'];

$table=$_POST['table_id'];

$total=$_POST['total_amount'];

$payment=$_POST['payment_method'];

$status=$_POST['order_status'];

$query="UPDATE orders SET

customer_name='$customer',

table_id='$table',

total_amount='$total',

payment_method='$payment',

order_status='$status'

WHERE order_id='$id'";

if(mysqli_query($conn,$query))
{
header("Location:view_order.php");
exit();
}
else
{
echo mysqli_error($conn);
}

}

?>