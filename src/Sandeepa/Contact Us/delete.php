<?php 

require 'config.php';

$id = $_GET['deleteid'];

    $sql = "DELETE FROM cusmessages WHERE MsgID='$id' ";
    $result = mysqli_query($con, $sql);

   
    if ($con->query($sql) === TRUE) {
        //echo "deleted successfully!";
        header("location:Cusmsg.php");
    } else {
        echo "Error: " . $sql . "<br>" . $con->error;
    }

    $con->close();


?>