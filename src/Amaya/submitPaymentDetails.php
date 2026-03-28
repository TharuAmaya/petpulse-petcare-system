<?php

require 'config.php';

$name =$_POST["name"];
$email =$_POST["email"];
$amount =$_POST["amount"];
$reason =$_POST["reason"];
$tid =$_POST["transaction_id"];

$sql= "INSERT INTO payment
 VALUES('','$name','$email','$amount','$reason','$tid')";

if($con->query($sql))
{
    echo "Insert Succesfully";
}
else{
    echo "Error".$con->error;
}

$con->close();

?>
