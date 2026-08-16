<?php
include("../includes/session.php");
include("../config/db.php");

if(isset($_POST['update_table']))
{
    $id = $_POST['table_id'];
    $table_name = $_POST['table_name'];
    $capacity = $_POST['capacity'];
    $status = $_POST['status'];

    $query = "UPDATE restaurant_tables
              SET
              table_name='$table_name',
              capacity='$capacity',
              status='$status'
              WHERE table_id='$id'";

    if(mysqli_query($conn,$query))
    {
        echo "<script>
        alert('Table Updated Successfully');
        window.location='view_table.php';
        </script>";
    }
    else
    {
        echo "<script>
        alert('Update Failed');
        window.history.back();
        </script>";
    }
}
?>