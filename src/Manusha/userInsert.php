<?php

require 'connect.php';

$clientName=$_POST['client_name'];
$petName=$_POST['pet_name'];
$appDate=$_POST['appointment_date'];
$serviceD=$_POST['service'];
$ContactNum=$_POST['contact_number'];

$sql="INSERT INTO client (clientName, petName, date, service, contact)  VALUES ('$clientName','$petName','$appDate','$serviceD','$ContactNum')";


if($con->query($sql))
{
    header("location:userAppointment.php");
}

else{
    echo "Error".$con->error;
}

$con->close();
?>