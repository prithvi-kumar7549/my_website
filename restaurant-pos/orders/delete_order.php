<?php

include("../includes/session.php");
include("../config/db.php");

$id=$_GET['id'];

mysqli_query($conn,"
DELETE FROM orders
WHERE order_id='$id'
");

header("Location:view_order.php");

?>