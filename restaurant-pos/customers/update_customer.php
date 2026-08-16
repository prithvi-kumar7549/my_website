<?php

include("../includes/session.php");
include("../config/db.php");

if(isset($_POST['update_customer']))
{
    $customer_id = intval($_POST['customer_id']);

    $customer_name = mysqli_real_escape_string(
        $conn,
        $_POST['customer_name']
    );

    $phone = mysqli_real_escape_string(
        $conn,
        $_POST['phone']
    );

    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

    $address = mysqli_real_escape_string(
        $conn,
        $_POST['address']
    );

    $sql = "UPDATE customers SET

            customer_name='$customer_name',
            phone='$phone',
            email='$email',
            address='$address'

            WHERE customer_id='$customer_id'";

    if(mysqli_query($conn, $sql))
    {
        header("Location: view_customers.php?msg=updated");
        exit();
    }
    else
    {
        echo "Update Error: " . mysqli_error($conn);
    }
}
else
{
    header("Location: view_customers.php");
    exit();
}

?>