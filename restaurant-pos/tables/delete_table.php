<?php
include("../includes/session.php");
include("../config/db.php");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM restaurant_tables WHERE table_id='$id'");

echo "<script>
alert('Table Deleted Successfully');
window.location='view_table.php';
</script>";
?>