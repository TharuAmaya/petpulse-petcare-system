<?php 

require 'connect.php';

$id = $_GET['deleteid'];


$sql = "DELETE FROM client WHERE ID = '$id'"; 


if ($con->query($sql) === TRUE) {
    
    header("location:readAppointment.php");
    exit(); 
} else {
    
    echo "Error: " . $sql . "<br>" . $con->error;
}

$con->close();

?>
