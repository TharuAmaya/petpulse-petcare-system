<?php

require 'config.php';

$id =$_POST["pid"];

$sql = "DELETE from payment WHERE payment_id = '$id'";

if($con->query($sql))
{
    echo "Deleted";
}
else{
    echo "Error";
}

?>