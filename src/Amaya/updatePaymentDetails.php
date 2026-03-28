<?php

require 'config.php';

$id = $_POST["pid"];
$name = $_POST["name"];
$email = $_POST["email"];
$amount = $_POST["amount"];
$reason = $_POST["reason"];
$tid =$_POST["transaction_id"];

if(empty($name)|| empty($email) ||empty($amount)||empty($reason)||empty($tid))
{
    echo "All Required";
}
else{
   $sql= "UPDATE payment set name = '$name',email = '$email',amount = '$amount',reason = '$reason', transaction_id = '$tid' WHERE payment_id = '$id' ";
   
   if($con->query($sql))
   {
       echo "Updated Succesfully";
   }
   else{
       echo "Error";
   }
}

?>