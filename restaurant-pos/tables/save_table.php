<?php
include("../includes/session.php");
include("../config/db.php");

if(isset($_POST['save_table']))
{
    $table_name = $_POST['table_name'];
    $capacity = $_POST['capacity'];
    $status = $_POST['status'];

    $query = "INSERT INTO restaurant_tables(table_name,capacity,status)
              VALUES('$table_name','$capacity','$status')";

    if(mysqli_query($conn,$query))
    {
        echo "<script>
        alert('Table Added Successfully');
        window.location='view_table.php';
        </script>";
    }
    else
    {
        echo "<script>
        alert('Failed');
        window.history.back();
        </script>";
    }
}
?>