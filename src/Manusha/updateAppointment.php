<?php
require 'connect.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $clientName = $_POST['client_name'];
    $petName = $_POST['pet_name'];
    $appDate = $_POST['appointment_date'];
    $serviceD = $_POST['service'];
    $ContactNum = $_POST['contact_number'];

    // Update the record in the database
    $sql = "UPDATE client SET clientName='$clientName', petName='$petName', date='$appDate', service='$serviceD', contact='$ContactNum' WHERE ID = $id";
    
    if($con->query($sql))
    {
        header("location:readAppointment.php");
    }else {
        echo "Error updating record: " . $con->error;
    }
} else {
    echo "ID not provided";
}

$con->close();
?>
