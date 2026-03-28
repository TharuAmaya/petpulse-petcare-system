<?php

require 'config.php';

$cusName = $_POST["cname"];
$cusPhone = $_POST["phone"];
$cusMail = $_POST["email"];
$cusMsg = $_POST["message"];

$sql = "INSERT INTO cusMessages VALUES ('','$cusName' , '$cusPhone' , '$cusMail' , '$cusMsg')";

if($con->query($sql))
{
    header("location:ContactUs.php");
}

else{
    echo "Error".$con->error;
}

$con->close();

?>