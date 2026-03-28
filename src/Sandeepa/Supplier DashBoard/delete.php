<?php 

require 'config.php';

$id = $_GET['deleteid'];

    $sql = "DELETE FROM inventory WHERE ProductID = '$id'";
    $result = mysqli_query($con, $sql);

   
    if ($con->query($sql) === TRUE) {
        //echo "deleted successfully!";
        header("location:SupplierDB.php");
    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }

    $con->close();


?>